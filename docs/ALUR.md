# Alur Aplikasi (Backend & Frontend)

## Backend (Ringkas)
- Auth:
  - `GET/POST /login` → `AuthController@showLogin/login`, redirect admin ke `admin.dashboard`, pendaki ke `landing`.
  - `GET/POST /register` → `RegistrasiController@create/store`, simpan pendaki dengan status menunggu verifikasi.
  - `POST /logout` → `AuthController@logout`.
- Pendaki:
  - Profil: `GET/PUT /profil` → `PendakiProfileController@show/update`, set `is_verified` kembali 0 saat update.
  - Dashboard: `GET /dashboard` view `pendaki.dashboard`.
  - Reservasi: `ReservasiController@index/create/store`, middleware auth; create/store butuh pendaki terverifikasi.
- Publik:
  - Landing: `LandingController@index` (hero, realtime, berita).
  - Realtime page: `RealtimeController@showPendakianTerkini`.
  - Berita/Blacklist/SOP: `BeritaController`, `BlacklistController`, `PeraturanController`.
- Admin (prefix `/admin`, middleware `auth,admin`):
  - Dashboard: grafik dan agregat (`Admin\DashboardController`).
  - Pendaki: verif/reject/delete (`Admin\PendakiManagementController`).
  - Reservasi: list/detail/update status, riwayat selesai (`Admin\ReservasiManagementController`, `Admin\ReservasiHistoryController`).
  - Blacklist: CRUD (`Admin\BlacklistManagementController`).
  - Berita: CRUD (`Admin\BeritaManagementController`).

## Frontend (Ringkas)
- Layout:
  - `layouts/landing` untuk publik (hero + navbar transparan).
  - `layouts/user` untuk user/publik dengan navbar/footer.
  - `layouts/auth` untuk halaman login/register.
  - `layouts/admin` untuk dashboard admin (AdminLTE look).
- Partial:
  - `navbar` (dropdown panduan + Sign In/Sign Up), `hero` (landing only), `page-hero` (hero umum non-landing), `realtime`, `berita`, `footer`.
- Halaman:
  - Publik/panduan: `pages/landing`, `pages/panduan-booking`, `pages/panduan-registrasi`.
  - Konten: `berita/index|show`, `blacklist/index`, `peraturan/tatatertib`, `pendakian/terkini`.
  - Reservasi pendaki: `reservasi/index`, `reservasi/create` (anggota dinamis).
  - Pendaki: `pendaki/dashboard`, `pendaki/detail` (profil & verifikasi).
  - Auth: `auth/login`, `auth/register`.
  - Admin: `admin/dashboard`, `admin/pendaki/*`, `admin/reservasi/*`, `admin/blacklist/*`, `admin/berita/*`.

## Data & Validasi Utama
- Pendaki: enum `id_kewarganegaraan (WNI/WNA)`, `id_identitas (KTP/Kartu Pelajar/SIM/Passport/KIAS)`, fisik, kontak, `is_verified`.
- Reservasi: status int 0–4, `anggota_data` (JSON) untuk anggota tambahan.
- Validasi registrasi: enum kewarganegaraan/identitas, password konfirmasi, nomor/email unik (pendakis & users).

## Catatan Penataan
- Struktur sudah sinkron (PSR-4 untuk controller/middleware; view terkelompok). Hindari memindah file tanpa update namespace/import dan `@extends/@include`.
- Jika memindah aset/style, pusatkan di `public/css/style.css` dan jalankan `php artisan view:clear` setelah perubahan besar pada view.
- Setelah rename/move kelas: jalankan `composer dump-autoload`.
