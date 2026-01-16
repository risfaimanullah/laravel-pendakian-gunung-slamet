# Arahan Penataan & Sinkronisasi

Struktur saat ini sudah sinkron (route → controller → view) tanpa file duplikat. Jika ingin menjaga keterbacaan, gunakan pola berikut:

## Backend
- Controller tetap di `app/Http/Controllers` dengan namespace PSR‑4 sesuai folder. Admin di subfolder `Admin`.
- Middleware di `app/Http/Middleware` (nama file = nama kelas).
- Route: fokus di `routes/web.php` dengan grup `guest`, `auth`, dan `auth+admin`.

## Frontend (View)
- Layout: `resources/views/layouts/{landing,user,auth,admin}.blade.php`.
- Partial: simpan di `resources/views/partials` (navbar, hero landing, page hero, realtime, berita, footer).
- Halaman fitur:
  - Publik: `resources/views/pages` (landing/panduan), `berita`, `blacklist`, `peraturan`.
  - Pendaki/User: `pendakian`, `reservasi`, `pendaki`, `auth` (login/register).
  - Admin: `resources/views/admin/{dashboard,pendaki,reservasi,blacklist,berita}` memakai `layouts/admin`.

## Asset
- Gambar di `public/images`.
- CSS kustom di `public/css/style.css`; pindahkan inline style ke sini bila perlu.

## Database
- Migrasi enum kewarganegaraan/identitas: `2025_12_10_000000_update_kewarganegaraan_identitas_columns.php`.
- Seeder dummy berita: `database/seeders/BeritaSeeder.php`.

## Praktik Aman Saat Menata
1. Jika memindah view: update `@extends`, `@include`, dan route/controller yang memanggilnya.
2. Jika memindah controller/middleware: pastikan namespace sesuai folder, lalu `composer dump-autoload`.
3. Setelah perubahan struktural: `php artisan view:clear` dan uji alur kunci (login/registrasi/reservasi/admin).
