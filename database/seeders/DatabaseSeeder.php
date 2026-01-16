<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        \App\Models\Pendaki::truncate();
        \App\Models\Reservasi::truncate();
        \App\Models\Kuota::truncate();
        Schema::enableForeignKeyConstraints();

        $this->call([
            AdminSeeder::class,
            BeritaSeeder::class,
            PendakiSeeder::class,
            KuotaSeeder::class,
            ReservasiSeeder::class,
        ]);
    }
}
