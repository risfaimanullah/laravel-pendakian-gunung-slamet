<?php

namespace Database\Seeders;

use App\Models\Pendaki;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PendakiSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['nama' => 'Andi Gunawan', 'email' => 'andi@example.com', 'jenis_kelamin' => 'Laki-laki', 'is_verified' => 1],
            ['nama' => 'Budi Santoso', 'email' => 'budi@example.com', 'jenis_kelamin' => 'Laki-laki', 'is_verified' => 0],
            ['nama' => 'Citra Lestari', 'email' => 'citra@example.com', 'jenis_kelamin' => 'Perempuan', 'is_verified' => 1],
            ['nama' => 'Dani Permana', 'email' => 'dani@example.com', 'jenis_kelamin' => 'Laki-laki', 'is_verified' => 1],
            ['nama' => 'Eka Wulandari', 'email' => 'eka@example.com', 'jenis_kelamin' => 'Perempuan', 'is_verified' => 1],
        ];

        foreach ($samples as $index => $row) {
            $user = User::updateOrCreate(
                ['email' => $row['email']],
                [
                    'username' => Str::slug(explode(' ', strtolower($row['nama']))[0]) . ($index + 1),
                    'email' => $row['email'],
                    'password' => Hash::make('password123'),
                    'role' => 'pendaki',
                ]
            );

            $kode = 'PD' . str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT);

            Pendaki::updateOrCreate(
                ['kode_pendaki' => $kode],
                [
                    'user_id' => $user->id,
                    'id_kewarganegaraan' => 'WNI',
                    'id_identitas' => 'KTP',
                    'nama_lengkap' => $row['nama'],
                    'nomor_identitas' => 'ID' . str_pad((string) ($index + 1000), 6, '0', STR_PAD_LEFT),
                    'no_telepon' => '08123' . str_pad((string) ($index + 11111), 6, '0', STR_PAD_LEFT),
                    'email' => $row['email'],
                    'jenis_kelamin' => $row['jenis_kelamin'],
                    'usia' => 25 + $index,
                    'berat_badan' => 60 + $index,
                    'tinggi_badan' => 165 + $index,
                    'alamat' => 'Alamat contoh #' . ($index + 1),
                    'is_verified' => $row['is_verified'],
                ]
            );
        }
    }
}
