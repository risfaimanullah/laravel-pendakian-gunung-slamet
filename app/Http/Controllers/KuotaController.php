<?php
namespace App\Http\Controllers;
use App\Models\Kuota;
use App\Models\Reservasi;
use Carbon\Carbon;

class KuotaController extends Controller
{
    public function index()
    {
        $monthInput = request('month', Carbon::now()->format('Y-m'));
        try {
            $monthDate = Carbon::createFromFormat('Y-m', $monthInput)->startOfMonth();
        } catch (\Exception $e) {
            $monthDate = Carbon::now()->startOfMonth();
        }
        $year = $monthDate->year;
        $month = $monthDate->month;
        $kuotas = Kuota::whereYear('tanggal', $year)
            ->whereMonth('tanggal', $month)
            ->orderBy('tanggal', 'asc')
            ->get()
            ->map(function ($k) {
                $dipakai = Reservasi::where('status', 2)
                    ->whereDate('tanggal_naik', '<=', $k->tanggal)
                    ->whereDate('tanggal_turun', '>=', $k->tanggal)
                    ->sum('jumlah_anggota');
                $k->computed_sisa = max(0, (int) ($k->kuota_total ?? 0) - (int) $dipakai);
                return $k;
            });
        // daftar 12 bulan terakhir untuk pilihan cepat
        $months = collect(range(0, 11))->map(function ($i) {
            $date = Carbon::now()->subMonths($i)->startOfMonth();
            return [
                'value' => $date->format('Y-m'),
                'label' => $date->translatedFormat('F Y'),
            ];
        });
        return view('pages.kuota', [
            'kuotas' => $kuotas,
            'selectedMonth' => $monthDate->format('Y-m'),
            'months' => $months,
        ]);
    }
    public function getToday()
    {
        $today = Carbon::today()->toDateString();
        $kuota = Kuota::where('tanggal', $today)->first();
        $dipakai = Reservasi::where('status', 2)
            ->whereDate('tanggal_naik', '<=', $today)
            ->whereDate('tanggal_turun', '>=', $today)
            ->sum('jumlah_anggota');
        $sisa = max(0, (int) ($kuota?->kuota_total ?? 0) - (int) $dipakai);
        return response()->json([
            'tanggal' => $today,
            'kuota_sisa' => $sisa,
            'kuota_total' => $kuota?->kuota_total ?? 0,
        ]);
    }
}
