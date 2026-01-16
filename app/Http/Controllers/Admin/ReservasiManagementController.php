<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Kuota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiManagementController extends Controller
{
    // Tampilkan daftar SEMUA registrasi pendakian
    public function index(Request $request)
    {
        $reservasis = Reservasi::with('pendaki')
            ->where('status', '!=', 3)
            ->latest()
            ->paginate(10);

        return view('admin.reservasi.index', compact('reservasis'));
    }
    // Detail 1 reservasi.
    public function show(Reservasi $reservasi)
    {
        $reservasi->load('pendaki');
        return view('admin.reservasi.show', compact('reservasi'));
    }
     // Ubah status reservasi (Disetujui, Ditolak, Diajukan).
    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'status' => 'required|integer|in:0,1,2,3,4,5,6',
            'alasan_penolakan' => 'nullable|required_if:status,4|string|max:500',
        ]);

        if ((int)$reservasi->status === 3) {
            return back()->with('error', 'Booking yang sudah selesai tidak dapat diubah.');
        }
        $newStatus = (int) $request->status;
        $alasan = $newStatus === 4 ? ($request->input('alasan_penolakan') ?? null) : null;

        DB::transaction(function () use ($reservasi, $newStatus, $alasan) {
            $oldStatus = (int) $reservasi->status;
            $jumlah = (int) ($reservasi->jumlah_anggota ?? 0);
            $reservasi->update([
                'status' => $newStatus,
                'alasan_penolakan' => $newStatus === 4 ? $alasan : null,
            ]);
            // Masuk status "Sedang Mendaki" -> kurangi kuota tanggal naik
            if ($oldStatus !== 2 && $newStatus === 2) {
                $kuotaNaik = Kuota::firstOrCreate(
                    ['tanggal' => $reservasi->tanggal_naik],
                    ['kuota_total' => 0, 'kuota_sisa' => 0, 'is_full' => false]
                );
                $kuotaNaik->decrement('kuota_sisa', $jumlah);
                if ($kuotaNaik->kuota_sisa <= 0) {
                    $kuotaNaik->update(['is_full' => true]);
                }
            }
            // Keluar dari status "Sedang Mendaki"
            if ($oldStatus === 2 && $newStatus !== 2) {
                if (in_array($newStatus, [3, 5], true)) {
                    // Selesai -> kembalikan di tanggal turun
                    $kuotaTurun = Kuota::firstOrCreate(
                        ['tanggal' => $reservasi->tanggal_turun],
                        ['kuota_total' => 0, 'kuota_sisa' => 0, 'is_full' => false]
                    );
                    $kuotaTurun->increment('kuota_sisa', $jumlah);
                    if ($kuotaTurun->kuota_sisa > 0) {
                        $kuotaTurun->update(['is_full' => false]);
                    }
                } else {
                    // Perubahan lain -> kembalikan ke tanggal naik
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
        return back()->with('success', 'Status reservasi berhasil diubah.');
    }
    // Hapus reservasi.
    public function destroy(Reservasi $reservasi)
    {
        $reservasi->delete();
        
        return redirect()->route('admin.reservasi.index') 
            ->with('success', 'Reservasi berhasil dihapus.');
    }
}
