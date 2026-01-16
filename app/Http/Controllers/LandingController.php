<?php
namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use App\Models\Kuota;
use App\Models\Reservasi;
class LandingController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();
        // Ambil data dari reservasi yang sedang aktif (status 2) dan berada dalam rentang tanggal
        $sedangMendaki = Reservasi::with('pendaki')
            ->whereDate('tanggal_naik', '<=', $today)
            ->whereDate('tanggal_turun', '>=', $today)
            ->where('status', 2)
            ->get();
        // Agregat realtime: hitung ketua + anggota_data (per gender)
        $totalPendakiAktif = 0;
        $genderCounts = ['Laki-laki' => 0, 'Perempuan' => 0];
        foreach ($sedangMendaki as $item) {
            // Ketua
            $genderKetua = optional($item->pendaki)->jenis_kelamin;
            if ($genderKetua === 'Laki-laki') {
                $genderCounts['Laki-laki']++;
            } elseif ($genderKetua === 'Perempuan') {
                $genderCounts['Perempuan']++;
            }
            $totalPendakiAktif++;

            // Anggota tambahan (jika ada)
            if (!empty($item->anggota_data) && is_array($item->anggota_data)) {
                foreach ($item->anggota_data as $anggota) {
                    $g = $anggota['jenis_kelamin'] ?? null;
                    if ($g === 'Laki-laki') {
                        $genderCounts['Laki-laki']++;
                    } elseif ($g === 'Perempuan') {
                        $genderCounts['Perempuan']++;
                    }
                    $totalPendakiAktif++;
                }
            }
        }
        // Data cuaca realtime dari API Open-Meteo
        $weatherData = null;
        try {
            $response = Http::get('https://api.open-meteo.com/v1/forecast', [
                'latitude' => -7.2809,
                'longitude' => 109.2958,
                'current_weather' => 'true',
                'temperature_unit' => 'celsius',
                'windspeed_unit' => 'ms',
                'timezone' => 'Asia/Jakarta',
            ]);
            if ($response->successful()) {
                $weatherData = $response->json()['current_weather'] ?? null;
            }
        } catch (\Exception $e) {
            // optional: tulis ke log jika perlu
        }

        // Hitung kuota hari ini (atau fallback terdekat)
        [$kuotaTotal, $kuotaSisa] = $this->resolveKuota($today);

        return view('pages.landing', [
            'sedangMendaki' => $sedangMendaki,
            'weatherData' => $weatherData,
            'totalPendakiAktif' => $totalPendakiAktif,
            'genderCounts' => $genderCounts,
            'kuotaTotal' => $kuotaTotal,
            'kuotaSisa' => $kuotaSisa,
        ]);
    }

    /**
     * Ambil kuota total & sisa untuk suatu tanggal dengan fallback kuota terdekat.
     */
    private function resolveKuota(string $date): array
    {
        $today = Carbon::today()->toDateString();
        if ($date < $today) {
            return [0, 0];
        }

        $dipakai = Reservasi::where('status', 2)
            ->whereDate('tanggal_naik', '<=', $date)
            ->whereDate('tanggal_turun', '>=', $date)
            ->sum('jumlah_anggota');

        $kuota = Kuota::whereDate('tanggal', $date)->first();
        if (!$kuota) {
            $kuota = Kuota::whereDate('tanggal', '>=', $date)->orderBy('tanggal', 'asc')->first()
                ?? Kuota::orderBy('tanggal', 'desc')->first();
        }

        $kuotaTotal = (int) ($kuota?->kuota_total ?? 0);
        if ($kuotaTotal === 0 && $kuota && $kuota->kuota_sisa > 0) {
            $kuotaTotal = (int) $kuota->kuota_sisa;
        }
        if ($kuotaTotal === 0 && $kuota) {
            $kuotaTotal = (int) (($kuota->kuota_sisa ?? 0) + $dipakai);
        }

        $kuotaSisa = max(0, $kuotaTotal - (int) $dipakai);

        return [$kuotaTotal, $kuotaSisa];
    }
}
