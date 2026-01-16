<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Berita;
use App\Models\Pendaki;
use App\Models\Reservasi;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        $currentYear = Carbon::now()->year;
        // Statistik umum
        $totalPendaki = Pendaki::count();
        $totalPendakiVerified = Pendaki::where('is_verified', 1)
            ->where('is_blacklisted', false)
            ->count();
        $totalPendakiUnverified = Pendaki::where('is_verified', 0)
            ->where('is_blacklisted', false)
            ->count();
        $totalBlacklist = Pendaki::where('is_blacklisted', true)->count();
        $totalBerita = Berita::count();
        $totalReservasi = Reservasi::count();
        // Total pendaki sedang mendaki hari ini (berdasarkan jumlah_anggota pada reservasi status=2 yang aktif)
        $pendakiSedangMendaki = Reservasi::whereDate('tanggal_naik', '<=', $today)
            ->whereDate('tanggal_turun', '>=', $today)
            ->where('status', 2)
            ->sum('jumlah_anggota');
        // Reservasi bulan ini (semua status)
        $reservasiBulanIni = Reservasi::whereMonth('tanggal_naik', Carbon::now()->month)
            ->whereYear('tanggal_naik', Carbon::now()->year)
            ->count();
        // Distribusi status reservasi (int 0-4)
        $statusMapping = [
            0 => 'Diajukan',
            1 => 'Disetujui',
            2 => 'Sedang Mendaki',
            3 => 'Selesai',
            4 => 'Ditolak',
            5 => 'Turun',
            6 => 'Dibatalkan',
        ];
        $reservasiStatusCounts = Reservasi::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');
        $reservasiStatusLabels = array_values($statusMapping);
        $reservasiStatusData = array_map(fn ($code) => (int) ($reservasiStatusCounts[$code] ?? 0), array_keys($statusMapping));
        // Data untuk grafik: jumlah pendaki terverifikasi per bulan
        $pendakiMonthly = Pendaki::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('COUNT(*) as jumlah'))
            ->whereYear('created_at', $currentYear)
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');
        // Data grafik: total anggota pada reservasi selesai per bulan (berdasarkan tanggal_naik)
        $reservasiSelesaiMonthly = Reservasi::select(
                DB::raw('MONTH(tanggal_naik) as bulan'),
                DB::raw('SUM(jumlah_anggota) as total_anggota')
            )
            ->whereYear('tanggal_naik', $currentYear)
            ->where('status', 3)
            ->groupBy('bulan')
            ->pluck('total_anggota', 'bulan')
            ->toArray();
        // Data grafik: berita per bulan
        $beritaMonthly = Berita::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('COUNT(*) as jumlah'))
            ->whereYear('created_at', $currentYear)
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');
        // Data grafik: blacklist per bulan
        $blacklistMonthly = Pendaki::select(DB::raw('MONTH(blacklist_start) as bulan'), DB::raw('COUNT(*) as jumlah'))
            ->whereYear('blacklist_start', $currentYear)
            ->where('is_blacklisted', true)
            ->groupBy('bulan')
            ->pluck('jumlah', 'bulan');
        // Siapkan data untuk grafik (array 1-12)
        $bulanLabels = [];
        $pendakiPerBulan = [];
        $reservasiPerBulan = [];
        $beritaPerBulan = [];
        $blacklistPerBulan = [];
        foreach (range(1, 12) as $bulan) {
            $bulanLabels[] = Carbon::create()->month($bulan)->translatedFormat('F');
            $pendakiPerBulan[] = (int) ($pendakiMonthly[$bulan] ?? 0);
            $reservasiPerBulan[] = (int) ($reservasiSelesaiMonthly[$bulan] ?? 0);
            $beritaPerBulan[] = (int) ($beritaMonthly[$bulan] ?? 0);
            $blacklistPerBulan[] = (int) ($blacklistMonthly[$bulan] ?? 0);
        }
        // Data grafik tahunan (tahun ini sampai 5 tahun ke depan)
        $yearStart = $currentYear;
        $yearEnd = $currentYear + 4;
        $pendakiYearly = Pendaki::select(DB::raw('YEAR(created_at) as tahun'), DB::raw('COUNT(*) as jumlah'))
            ->whereYear('created_at', '>=', $yearStart)
            ->whereYear('created_at', '<=', $yearEnd)
            ->groupBy('tahun')
            ->pluck('jumlah', 'tahun');
        $reservasiYearly = Reservasi::select(DB::raw('YEAR(tanggal_naik) as tahun'), DB::raw('COUNT(*) as total'))
            ->whereYear('tanggal_naik', '>=', $yearStart)
            ->whereYear('tanggal_naik', '<=', $yearEnd)
            ->groupBy('tahun')
            ->pluck('total', 'tahun');
        $beritaYearly = Berita::select(DB::raw('YEAR(created_at) as tahun'), DB::raw('COUNT(*) as total'))
            ->whereYear('created_at', '>=', $yearStart)
            ->whereYear('created_at', '<=', $yearEnd)
            ->groupBy('tahun')
            ->pluck('total', 'tahun');
        $blacklistYearly = Pendaki::select(DB::raw('YEAR(blacklist_start) as tahun'), DB::raw('COUNT(*) as total'))
            ->whereYear('blacklist_start', '>=', $yearStart)
            ->whereYear('blacklist_start', '<=', $yearEnd)
            ->where('is_blacklisted', true)
            ->groupBy('tahun')
            ->pluck('total', 'tahun');
        $yearLabels = [];
        $yearPendaki = [];
        $yearReservasi = [];
        $yearBerita = [];
        $yearBlacklist = [];
        foreach (range($yearStart, $yearEnd) as $year) {
            $yearLabels[] = (string) $year;
            $yearPendaki[] = (int) ($pendakiYearly[$year] ?? 0);
            $yearReservasi[] = (int) ($reservasiYearly[$year] ?? 0);
            $yearBerita[] = (int) ($beritaYearly[$year] ?? 0);
            $yearBlacklist[] = (int) ($blacklistYearly[$year] ?? 0);
        }
        return view('admin.dashboard', compact(
            'totalPendaki',
            'totalPendakiVerified',
            'totalPendakiUnverified',
            'totalBlacklist',
            'totalBerita',
            'totalReservasi',
            'pendakiSedangMendaki',
            'reservasiBulanIni',
            'reservasiStatusLabels',
            'reservasiStatusData',
            'bulanLabels',
            'pendakiPerBulan',
            'reservasiPerBulan',
            'beritaPerBulan',
            'blacklistPerBulan',
            'yearLabels',
            'yearPendaki',
            'yearReservasi',
            'yearBerita',
            'yearBlacklist',
        ));
    }
}
