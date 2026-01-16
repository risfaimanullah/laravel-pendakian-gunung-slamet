<?php
namespace App\Http\Controllers;
use App\Models\Reservasi;
use App\Models\Kuota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    public function index()
    {
        $pendaki = Auth::user()->pendaki;

        $reservasis = $pendaki
            ? Reservasi::where('pendaki_id', $pendaki->id)
                ->with('pendaki')
                ->latest()
                ->paginate(10)
            : new \Illuminate\Pagination\LengthAwarePaginator([], 0, 10);

        return view('reservasi.index', compact('reservasis'));
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->withErrors(['error' => 'Anda harus login untuk membuat reservasi.']);
        }

        $pendaki = Auth::user()->pendaki;

        if (!$pendaki) {
            return redirect()->route('profil.show')->withErrors(['error' => 'Data pendaki tidak ditemukan. Lengkapi profil Anda terlebih dahulu.']);
        }

        if ((int) $pendaki->is_verified !== 1) {
            return redirect()->route('profil.show')->withErrors(['error' => 'Profil Anda belum diverifikasi oleh Admin.']);
        }

        if ($pendaki->isBlacklistActive()) {
            return redirect()->route('profil.show')->withErrors(['error' => 'Anda masuk daftar blacklist dan tidak bisa melakukan reservasi.']);
        }

        return view('reservasi.create', compact('pendaki'));
    }

    public function store(Request $request)
    {
        $pendaki = Auth::user()->pendaki;

        if (!$pendaki) {
            return redirect()->route('profil.show')->withErrors(['error' => 'Data pendaki tidak ditemukan.']);
        }

        if ((int) $pendaki->is_verified === -1) {
            return redirect()->route('profil.show')->withErrors(['error' => 'Pendaftaran pendaki Anda ditolak. Ajukan ulang data sebelum melakukan reservasi.']);
        }

        if ((int) $pendaki->is_verified !== 1) {
            return redirect()->route('profil.show')->withErrors(['error' => 'Profil Anda belum diverifikasi oleh Admin.']);
        }

        if ($pendaki->isBlacklistActive()) {
            return redirect()->route('profil.show')->withErrors(['error' => 'Anda masuk daftar blacklist dan tidak bisa melakukan reservasi.']);
        }

        $data = $request->validate([
            'nama'               => 'required|string|max:255',
            'usia'               => 'required|integer|min:1',
            'no_telepon'         => 'required|string|max:255',
            'no_telepon_darurat' => 'nullable|string|max:255',
            'alamat'             => 'required|string|max:255',
            'jumlah_anggota'     => 'required|integer|min:1',
            'jenis_kegiatan'     => 'required|in:Tektok,Camp',
            'tanggal_naik'       => 'required|date|after_or_equal:today',
            'tanggal_turun'      => 'required|date|after_or_equal:tanggal_naik',
            'anggota'            => 'nullable|array',
            'anggota.*.nama'     => 'required_with:anggota|string|max:255',
            'anggota.*.jenis_kelamin' => 'required_with:anggota|in:Laki-laki,Perempuan',
            'anggota.*.usia'     => 'nullable|integer|min:1',
            'anggota.*.alamat'   => 'nullable|string|max:255',
            'anggota.*.no_hp'    => 'nullable|string|max:255',
            'anggota.*.no_hp_keluarga' => 'nullable|string|max:255',
            'surat_sehat'        => 'nullable|image|mimes:jpeg,jpg,png|max:3072',
            'metode_pembayaran'  => 'required|in:bayar di pos,transfer',
            'bukti_pembayaran'   => 'nullable|required_if:metode_pembayaran,transfer|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ]);

        // Batasi 1 reservasi per pendaki per tanggal_naik
        $alreadyBooked = Reservasi::where('pendaki_id', $pendaki->id)
            ->whereDate('tanggal_naik', $data['tanggal_naik'])
            ->whereNotIn('status', [3, 4, 6]) // abaikan yang sudah selesai/ditolak/dibatalkan
            ->exists();
        if ($alreadyBooked) {
            return redirect()->route('reservasi.index')->withErrors(['error' => 'Anda sudah memiliki reservasi pada tanggal tersebut.'])->withInput();
        }

        $anggotaList = [];
        if (!empty($data['anggota'])) {
            foreach ($data['anggota'] as $anggota) {
                $anggotaList[] = [
                    'nama' => $anggota['nama'] ?? null,
                    'jenis_kelamin' => $anggota['jenis_kelamin'] ?? null,
                    'usia' => $anggota['usia'] ?? null,
                    'alamat' => $anggota['alamat'] ?? null,
                    'no_hp' => $anggota['no_hp'] ?? null,
                    'no_hp_keluarga' => $anggota['no_hp_keluarga'] ?? null,
                ];
            }
        }

        // Validasi jumlah anggota sesuai input (ketua + anggota lain)
        if ($data['jumlah_anggota'] > 1) {
            if (empty($anggotaList)) {
                return back()->withErrors(['anggota' => 'Isi data anggota sesuai jumlah yang diinput.'])->withInput();
            }
            if (count($anggotaList) !== ($data['jumlah_anggota'] - 1)) {
                return back()->withErrors(['anggota' => 'Jumlah anggota tidak sesuai dengan data yang diisi.'])->withInput();
            }
        }

        // Kuota harian berdasarkan tanggal naik
        if (now()->toDateString() > $data['tanggal_naik']) {
            return back()->withErrors(['tanggal_naik' => 'Tanggal pendakian sudah lewat. Silakan pilih tanggal yang masih tersedia.'])->withInput();
        }

        $kuota = Kuota::firstOrCreate(
            ['tanggal' => $data['tanggal_naik']],
            ['kuota_total' => 0, 'kuota_sisa' => 0, 'is_full' => false]
        );
        if ($kuota->is_full || $kuota->kuota_sisa < $data['jumlah_anggota']) {
            return back()->withErrors(['jumlah_anggota' => 'Kuota pendakian untuk tanggal tersebut tidak mencukupi atau sudah penuh. Sisa: '.$kuota->kuota_sisa])->withInput();
        }

        $suratSehatPath = null;
        if ($request->hasFile('surat_sehat')) {
            $suratSehatPath = $request->file('surat_sehat')->store('surat_sehat', 'public');
        }

        $buktiPembayaranPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPembayaranPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        // Kode pendakian sederhana: PND-XXXX (4 alfanumerik)
        $kodeReservasi = 'PND-' . strtoupper(Str::random(4));

        Reservasi::create([
            'kode_reservasi'    => $kodeReservasi,
            'pendaki_id'        => $pendaki->id,
            'nama'               => $data['nama'],
            'usia'               => $data['usia'],
            'no_telepon'         => $data['no_telepon'],
            'no_telepon_darurat' => $data['no_telepon_darurat'] ?? null,
            'alamat'             => $data['alamat'],
            'jumlah_anggota'     => $data['jumlah_anggota'],
            'jenis_kegiatan'     => $data['jenis_kegiatan'],
            'anggota_data'       => $anggotaList,
            'surat_sehat'        => $suratSehatPath,
            'tanggal_naik'       => $data['tanggal_naik'],
            'tanggal_turun'      => $data['tanggal_turun'],
            'status'             => 0, // 0 = diajukan
            'metode_pembayaran'  => $data['metode_pembayaran'],
            'bukti_pembayaran'   => $buktiPembayaranPath,
        ]);

        return redirect()->route('reservasi.index')->with('success', 'Reservasi berhasil dikirim!');
    }

    public function pembayaran(Reservasi $reservasi)
    {
        $this->authorizeReservasi($reservasi);

        return view('reservasi.pembayaran', compact('reservasi'));
    }

    public function laporan(Reservasi $reservasi)
    {
        $this->authorizeReservasi($reservasi);

        if (!in_array((int) $reservasi->status, [2, 5], true)) {
            return redirect()->route('reservasi.index')
                ->withErrors(['error' => 'Laporan hanya tersedia saat pendakian berstatus Sedang Mendaki atau Turun.']);
        }

        return view('reservasi.laporan', compact('reservasi'));
    }

    public function updateLaporan(Request $request, Reservasi $reservasi)
    {
        $this->authorizeReservasi($reservasi);

        if (!in_array((int) $reservasi->status, [2, 5], true)) {
            return back()->withErrors(['error' => 'Status pendakian tidak mendukung pembaruan laporan.']);
        }

        $data = $request->validate([
            'catatan' => 'required|string|min:10|max:500',
        ]);

        $reservasi->update([
            'laporan_mendaki' => $data['catatan'],
            'laporan_mendaki_at' => now(),
        ]);

        return back()->with('success', 'Laporan pendakian berhasil disimpan.');
    }

    public function updateStatusMendaki(Request $request, Reservasi $reservasi)
    {
        $this->authorizeReservasi($reservasi);

        $request->validate([
            'aksi' => 'required|in:turun,selesai',
        ]);

        $currentStatus = (int) $reservasi->status;
        if (!in_array($currentStatus, [2, 5], true)) {
            return back()->withErrors(['error' => 'Status hanya dapat diubah ketika pendakian sedang berlangsung atau sudah ditandai turun.']);
        }

        $targetStatus = $request->aksi === 'turun' ? 5 : 3;

        DB::transaction(function () use ($reservasi, $currentStatus, $targetStatus) {
            $jumlah = (int) ($reservasi->jumlah_anggota ?? 0);

            $reservasi->update(['status' => $targetStatus]);

            // Bila keluar dari status "Sedang Mendaki", kembalikan kuota sesuai tanggal turun
            if ($currentStatus === 2 && $targetStatus !== 2) {
                if (in_array($targetStatus, [3, 5], true)) {
                    $kuotaTurun = Kuota::firstOrCreate(
                        ['tanggal' => $reservasi->tanggal_turun],
                        ['kuota_total' => 0, 'kuota_sisa' => 0, 'is_full' => false]
                    );
                    $kuotaTurun->increment('kuota_sisa', $jumlah);
                    if ($kuotaTurun->kuota_sisa > 0) {
                        $kuotaTurun->update(['is_full' => false]);
                    }
                } else {
                    $kuotaNaik = Kuota::whereDate('tanggal', $reservasi->tanggal_naik)->first();
                    if ($kuotaNaik) {
                        $kuotaNaik->increment('kuota_sisa', $jumlah);
                        if ($kuotaNaik->kuota_sisa > 0) {
                            $kuotaNaik->update(['is_full' => false]);
                        }
                    }
                }
            }
        });

        return back()->with('success', $targetStatus === 5 ? 'Status diperbarui menjadi Turun.' : 'Pendakian ditandai selesai.');
    }

    public function updatePembayaran(Request $request, Reservasi $reservasi)
    {
        $this->authorizeReservasi($reservasi);

        $data = $request->validate([
            'metode_pembayaran' => 'required|in:bayar di pos,transfer',
            'bukti_pembayaran'  => 'nullable|required_if:metode_pembayaran,transfer|file|mimes:jpg,jpeg,png,pdf|max:4096',
        ], [
            'bukti_pembayaran.required_if' => 'Unggah bukti pembayaran jika memilih transfer.',
        ]);

        $buktiPembayaranPath = $reservasi->bukti_pembayaran;
        if ($request->hasFile('bukti_pembayaran')) {
            if ($reservasi->bukti_pembayaran) {
                Storage::disk('public')->delete($reservasi->bukti_pembayaran);
            }
            $buktiPembayaranPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        $reservasi->update([
            'metode_pembayaran' => $data['metode_pembayaran'],
            'bukti_pembayaran'  => $buktiPembayaranPath,
        ]);

        return back()->with('success', 'Data pembayaran berhasil diperbarui.');
    }

    public function print(Reservasi $reservasi)
    {
        $this->authorizeReservasi($reservasi);

        if (!in_array((int) $reservasi->status, [1, 2, 3, 5], true)) {
            return back()->withErrors(['error' => 'Bukti reservasi hanya dapat dicetak setelah disetujui.']);
        }

        $reservasi->load('pendaki');

        $pdf = Pdf::loadView('reservasi.print', ['reservasi' => $reservasi]);

        return $pdf->download('bukti-reservasi-' . ($reservasi->pendaki->kode_pendaki ?? 'pendaki') . '.pdf');
    }

    public function cancel(Reservasi $reservasi)
    {
        $this->authorizeReservasi($reservasi);

        if (!in_array((int) $reservasi->status, [0, 1], true)) {
            return back()->withErrors(['error' => 'Pembatalan hanya bisa dilakukan saat status masih Diajukan atau Disetujui.']);
        }

        $reservasi->update(['status' => 6]); // 6 = Dibatalkan oleh pendaki

        return back()->with('success', 'Reservasi berhasil dibatalkan.');
    }

    private function authorizeReservasi(Reservasi $reservasi): void
    {
        $pendaki = Auth::user()->pendaki ?? null;

        if (!$pendaki || $reservasi->pendaki_id !== $pendaki->id) {
            abort(403, 'Anda tidak memiliki akses ke reservasi ini.');
        }
    }
}
