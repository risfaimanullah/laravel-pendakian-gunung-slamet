<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class PendakiFactory extends Factory
{
    public function definition(): array
    {
        return [
            'kode_pendaki'       => Str::upper(Str::random(6)),
            'id_kewarganegaraan' => 'WNI',
            'id_identitas'       => 'KTP',
            'foto_identitas'     => null,

            'nama_lengkap'    => $this->faker->name(),
            'nomor_identitas' => $this->faker->unique()->numerify('################'),
            'no_telepon'      => $this->faker->phoneNumber(),
            'email'           => $this->faker->unique()->safeEmail(),
            'email_verified_at' => null,

            'jenis_kelamin'   => $this->faker->randomElement(['Laki-laki', 'Perempuan']),
            'usia'            => $this->faker->numberBetween(18, 55),
            'berat_badan'     => $this->faker->numberBetween(45, 90),
            'tinggi_badan'    => $this->faker->numberBetween(150, 190),
            'alamat'          => $this->faker->address(),

            'is_verified'     => 1,
        ];
    }
}
