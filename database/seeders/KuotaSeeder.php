<?php

namespace Database\Seeders;

use App\Models\Kuota;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class KuotaSeeder extends Seeder
{
    public function run(): void
    {
        // Kosongkan tabel kuota agar admin bisa mengisi manual dari panel.
        Kuota::truncate();
    }
}
