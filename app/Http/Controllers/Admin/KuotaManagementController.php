<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Kuota;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KuotaManagementController extends Controller
{
    public function index()
    {
        $selectedMonth = request('bulan', now()->format('Y-m'));
        $kuotas = Kuota::whereRaw("DATE_FORMAT(tanggal, '%Y-%m') = ?", [$selectedMonth])
            ->orderBy('tanggal', 'asc')
            ->paginate(31)
            ->withQueryString();
        // hitung sisa dinamis berdasarkan pendaki yang masih di jalur (status 2) untuk setiap tanggal
        $today = Carbon::today()->toDateString();
        $kuotas->getCollection()->transform(function ($k) use ($today) {
            // jika tanggal sudah lewat, set sisa 0 agar sinkron
            if ($k->tanggal < $today) {
                $k->computed_sisa = 0;
                return $k;
            }
            $dipakai = \App\Models\Reservasi::where('status', 2)
                ->whereDate('tanggal_naik', '<=', $k->tanggal)
                ->whereDate('tanggal_turun', '>=', $k->tanggal)
                ->sum('jumlah_anggota');
            $k->computed_sisa = max(0, (int) ($k->kuota_total ?? 0) - (int) $dipakai);
            return $k;
        });
        return view('admin.kuota.index', compact('kuotas', 'selectedMonth'));
    }
    public function store(Request $request)
    {
        $mode = $request->input('mode', 'day');
        if ($mode === 'month') {
            $data = $request->validate([
                'bulan' => 'required|date_format:Y-m',
                'kuota_total_bulan' => 'required|integer|min:0',
            ]);
            $start = \Carbon\Carbon::createFromFormat('Y-m', $data['bulan'])->startOfMonth();
            $end = (clone $start)->endOfMonth();
            $cursor = $start->copy();
            while ($cursor->lessThanOrEqualTo($end)) {
                Kuota::updateOrCreate(
                    ['tanggal' => $cursor->toDateString()],
                    [
                        'kuota_total' => $data['kuota_total_bulan'],
                        'kuota_sisa' => $data['kuota_total_bulan'], // simpan saja, sisa dihitung dinamis di view
                        'is_full' => false,
                    ]
                );
                $cursor->addDay();
            }
            return back()->with('success', 'Kuota bulanan berhasil dibuat/diupdate.');
        }
        $data = $request->validate([
            'tanggal' => 'required|date',
            'kuota_total' => 'required|integer|min:0',
        ]);
        Kuota::updateOrCreate(
            ['tanggal' => $data['tanggal']],
            [
                'kuota_total' => $data['kuota_total'],
                'kuota_sisa' => $data['kuota_total'], // sisa akan dihitung dinamis
                'is_full' => false,
            ]
        );
        return back()->with('success', 'Kuota harian berhasil diupdate.');
    }
}
