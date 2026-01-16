<?php
namespace App\Http\Controllers;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;
use App\Models\Kuota;
use App\Models\Reservasi;

class RealtimeController extends Controller
{
    public function showPendakianTerkini()
    {
        $today = Carbon::today()->toDateString();

        [$totalPendakiAktif, $genderCounts, $sedangMendaki] = $this->aggregatePendaki($today);
        $weatherData = $this->fetchWeather();
        [$kuotaTodayTotal, $kuotaToday] = $this->resolveKuota($today);

        return view('pendakian.terkini', [
            'sedangMendaki' => $sedangMendaki,
            'weatherData' => $weatherData,
            'totalPendakiAktif' => $totalPendakiAktif,
            'genderCounts' => $genderCounts,
            'kuotaSisa' => $kuotaToday,
            'kuotaTotal' => $kuotaTodayTotal,
        ]);
    }

    /**
     * Endpoint JSON untuk data realtime (pendaki & kuota).
     */
    public function realtimeData()
    {
        $today = Carbon::today()->toDateString();

        [$totalPendakiAktif, $genderCounts] = $this->aggregatePendaki($today);
        [$kuotaTodayTotal, $kuotaToday] = $this->resolveKuota($today);
        $weatherData = $this->fetchWeather();

        return response()->json([
            'totalPendakiAktif' => $totalPendakiAktif,
            'laki' => $genderCounts['Laki-laki'],
            'perempuan' => $genderCounts['Perempuan'],
            'kuota_sisa' => $kuotaToday,
            'kuota_total' => $kuotaTodayTotal,
            'tanggal' => $today,
            'weather' => $weatherData,
        ]);
    }

    /**
     * Ambil kuota total & sisa untuk suatu tanggal dengan fallback ke kuota bulan berjalan.
     */
    protected function resolveKuota(string $date): array
    {
        $today = Carbon::today()->toDateString();
        // Jika tanggal sudah lewat, anggap kuota 0 agar tampilan sinkron
        if ($date < $today) {
            return [0, 0];
        }

        $dipakai = Reservasi::where('status', 2)
            ->whereDate('tanggal_naik', '<=', $date)
            ->whereDate('tanggal_turun', '>=', $date)
            ->sum('jumlah_anggota');

        // Ambil kuota tepat hari ini jika ada
        $kuota = Kuota::whereDate('tanggal', $date)->first();
        // Jika tidak ada, pakai kuota terdekat di masa depan, jika tidak ada lagi pakai kuota terakhir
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

        $kuotaSisa = max(0, (int) $kuotaTotal - (int) $dipakai);

        return [(int) $kuotaTotal, $kuotaSisa];
    }

    /**
     * Hitung total pendaki aktif dan breakdown gender untuk tanggal tertentu.
     */
    protected function aggregatePendaki(string $date): array
    {
        $sedangMendaki = Reservasi::with('pendaki')
            ->whereDate('tanggal_naik', '<=', $date)
            ->whereDate('tanggal_turun', '>=', $date)
            ->where('status', 2)
            ->get();

        $totalPendakiAktif = 0;
        $genderCounts = ['Laki-laki' => 0, 'Perempuan' => 0];
        foreach ($sedangMendaki as $item) {
            // Ketua
            $ketuaGender = optional($item->pendaki)->jenis_kelamin;
            $genderCounts[$ketuaGender] = ($genderCounts[$ketuaGender] ?? 0) + 1;

            // Anggota
            if (!empty($item->anggota_data)) {
                foreach ($item->anggota_data as $anggota) {
                    $gender = $anggota['jenis_kelamin'] ?? null;
                    if ($gender === 'Laki-laki') {
                        $genderCounts['Laki-laki'] = ($genderCounts['Laki-laki'] ?? 0) + 1;
                    } elseif ($gender === 'Perempuan') {
                        $genderCounts['Perempuan'] = ($genderCounts['Perempuan'] ?? 0) + 1;
                    }
                    $totalPendakiAktif += 1;
                }
            }
            $totalPendakiAktif += 1; // ketua
        }

        return [$totalPendakiAktif, $genderCounts, $sedangMendaki];
    }

    /**
     * Ambil data cuaca realtime (cache optional bisa ditambahkan jika perlu).
     */
    protected function fetchWeather()
    {
        $payload = null;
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
                $payload = $response->json()['current_weather'] ?? null;
            }
        } catch (\Exception $e) {
            // log jika diperlukan
        }

        // fallback sederhana jika sumber utama gagal
        if (!$payload) {
            try {
                $fallback = Http::get('https://goweather.herokuapp.com/weather/Pemalang');
                if ($fallback->successful()) {
                    $json = $fallback->json();
                    $temp = $json['temperature'] ?? null; // contoh: "+27 °C"
                    $winds = $json['wind'] ?? null;       // contoh: "5 km/h"
                    $payload = [
                        'temperature' => $temp ? preg_replace('/[^0-9\.\-]/', '', $temp) : null,
                        'windspeed' => $winds ? preg_replace('/[^0-9\.\-]/', '', $winds) : null,
                        'winddirection' => null,
                        'weathercode' => $json['description'] ?? null,
                    ];
                }
            } catch (\Exception $e) {
                // silently ignore
            }
        }

        // Normalisasi angka ke float 1 desimal jika tersedia
        if ($payload && isset($payload['temperature'])) {
            $payload['temperature'] = is_numeric($payload['temperature']) ? round((float) $payload['temperature'], 1) : $payload['temperature'];
        }
        if ($payload && isset($payload['windspeed'])) {
            $payload['windspeed'] = is_numeric($payload['windspeed']) ? round((float) $payload['windspeed'], 2) : $payload['windspeed'];
        }

        return $payload;
    }
}
