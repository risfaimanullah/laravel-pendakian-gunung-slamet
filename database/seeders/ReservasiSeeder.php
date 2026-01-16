<?php

namespace Database\Seeders;

use App\Models\Reservasi;
use App\Models\Pendaki;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ReservasiSeeder extends Seeder
{
    public function run(): void
    {
        $pendakis = Pendaki::where('is_verified', 1)->get()->keyBy('kode_pendaki');
        if ($pendakis->isEmpty()) {
            return;
        }

        $today = Carbon::today();

        $rows = [
            [
                'kode' => 'PD0001',
                'status' => 0,
                'tanggal_naik' => $today->copy()->addDays(3),
                'tanggal_turun' => $today->copy()->addDays(4),
            ],
            [
                'kode' => 'PD0003',
                'status' => 1,
                'tanggal_naik' => $today->copy()->addDays(5),
                'tanggal_turun' => $today->copy()->addDays(6),
            ],
            [
                'kode' => 'PD0004',
                'status' => 2,
                'tanggal_naik' => $today->copy(),
                'tanggal_turun' => $today->copy()->addDay(),
            ],
            [
                'kode' => 'PD0005',
                'status' => 3,
                'tanggal_naik' => $today->copy()->subDays(3),
                'tanggal_turun' => $today->copy()->subDays(2),
            ],
            [
                'kode' => 'PD0002',
                'status' => 4,
                'tanggal_naik' => $today->copy()->addDays(10),
                'tanggal_turun' => $today->copy()->addDays(11),
            ],
        ];

        foreach ($rows as $idx => $row) {
            $pendaki = $pendakis->get($row['kode']);
            if (!$pendaki) {
                continue;
            }

            Reservasi::create([
                'kode_reservasi' => 'RSV-SEED-' . strtoupper(Str::random(4)) . '-' . ($idx + 1),
                'pendaki_id' => $pendaki->id,
                'nama' => $pendaki->nama_lengkap,
                'usia' => $pendaki->usia,
                'no_telepon' => $pendaki->no_telepon,
                'alamat' => $pendaki->alamat,
                'jumlah_anggota' => 3 + $idx,
                'jenis_kegiatan' => $idx % 2 === 0 ? 'Tektok' : 'Camp',
                'anggota_data' => [
                    ['nama' => 'Anggota A' . $idx, 'jenis_kelamin' => 'Laki-laki', 'usia' => 25, 'alamat' => 'Alamat A'],
                    ['nama' => 'Anggota B' . $idx, 'jenis_kelamin' => 'Perempuan', 'usia' => 26, 'alamat' => 'Alamat B'],
                ],
                'tanggal_naik' => $row['tanggal_naik'],
                'tanggal_turun' => $row['tanggal_turun'],
                'status' => $row['status'],
                'metode_pembayaran' => $idx % 2 === 0 ? 'transfer' : 'bayar di pos',
                'bukti_pembayaran' => null,
            ]);
        }
    }
}
