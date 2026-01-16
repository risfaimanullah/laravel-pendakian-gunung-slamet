# Dokumentasi Singkat Struktur Proyek

## Routing
- `routes/web.php` mengelompokkan route publik, auth, user, dan admin. Admin memakai middleware `auth` + `admin`; user memakai `auth`.

## Middleware
- `app/Http/Kernel.php` mendaftarkan middleware global dan route.
- `app/Http/Middleware/AdminMiddleware.php` memastikan role admin.
- `app/Http/Middleware/VerifiedPendakiMiddleware.php` mengunci fitur reservasi untuk pendaki terverifikasi.
- `app/Http/Middleware/RedirectIfAuthenticated.php` mengarahkan ulang user yang sudah login.

## Controller
- Publik/User: login/registrasi (`AuthController`, `RegistrasiController`), landing/realtime (`LandingController`, `RealtimeController`), konten (`BeritaController`, `BlacklistController`, `PeraturanController`), profil pendaki (`Pendaki\PendakiProfileController`), reservasi (`ReservasiController`).
- Admin: dashboard, pendaki, reservasi (+riwayat), blacklist, berita di namespace `App\Http\Controllers\Admin`.

## Model & Database
- Model utama: `User`, `Pendaki`, `Reservasi`, `Berita`, `Blacklist`.
- Migrasi enum kewarganegaraan/identitas: `2025_12_10_000000_update_kewarganegaraan_identitas_columns.php`.
- Seeder berita: `database/seeders/BeritaSeeder.php` (20 data dummy dengan gambar placeholder).

## Views & Layout
- Layout utama: `resources/views/layouts/landing.blade.php` (publik), `layouts/user.blade.php` (user/publik dengan navbar), `layouts/admin.blade.php` (AdminLTE look), `layouts/auth.blade.php` (halaman auth).
- Partial: `partials/navbar.blade.php`, `hero.blade.php` (landing), `page-hero.blade.php` (hero umum non-landing), `realtime.blade.php`, `berita.blade.php`, `footer.blade.php`.
- Halaman: landing (`pages/landing.blade.php`), panduan booking/registrasi, berita, blacklist, SOP, pendakian terkini, reservasi (index/create), pendaki dashboard/profil, login/register.

## Catatan Kebersihan
- Folder dan file duplikat/tak terpakai sudah dihapus: controller duplikat blacklist, layout admin duplikat, view pendaki index lama, fitur admin “pendakian_terkini” yang tidak diroute.
- Partial `showberita` lama telah dihapus karena tidak direferensikan.

## Alur Utama
- Registrasi → akun dibuat dengan status menunggu verifikasi admin (enum kewarganegaraan/identitas).
- Login: admin diarahkan ke dashboard admin; pendaki ke landing dengan akses profil/reservasi.
- Pendaki terverifikasi dapat membuat reservasi (jumlah anggota & data anggota tersimpan di JSON).
- Admin mengelola pendaki, reservasi (termasuk riwayat selesai), blacklist, berita via dashboard.
