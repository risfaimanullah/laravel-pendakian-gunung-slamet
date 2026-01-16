<?php

namespace Database\Seeders;

use App\Models\Berita;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class BeritaSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();
        if (!$admin) {
            // fallback: buat admin default jika belum ada
            $admin = User::factory()->create([
                'username' => 'admin-seeder',
                'email' => 'admin-seeder@example.com',
                'role' => 'admin',
            ]);
        }

        $sourceImage = public_path('images/bghero.jpg');
        if (!file_exists($sourceImage)) {
            // jika tidak ada, buat placeholder sederhana
            $placeholder = 'Placeholder berita';
            Storage::disk('public')->put('berita/placeholder.txt', $placeholder);
            $sourceImage = Storage::disk('public')->path('berita/placeholder.txt');
        }

        // seed 20 berita
        for ($i = 1; $i <= 20; $i++) {
            $slugName = 'berita-seed-' . $i . '.jpg';
            $target = 'berita/' . $slugName;

            // salin sumber ke storage publik
            if (file_exists($sourceImage)) {
                Storage::disk('public')->put($target, file_get_contents($sourceImage));
            }

            Berita::create([
                'judul' => 'Berita Pendakian #' . $i,
                'deskripsi' => 'Update kegiatan pendakian Slamet ke-' . $i . ' dengan cuaca cerah dan jalur aman. Informasi ini bersifat contoh seed.',
                'gambar' => $target,
                'admin_id' => $admin->id,
                'created_at' => Carbon::now()->subDays($i),
                'updated_at' => Carbon::now()->subDays($i),
            ]);
        }
    }
}
