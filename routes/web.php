<?php
use Illuminate\Support\Facades\Route;

// PUBLIC CONTROLLERS
use App\Http\Controllers\AuthController;
use App\Http\Controllers\RegistrasiController;
use App\Http\Controllers\ReservasiController;
use App\Http\Controllers\BlacklistController;
use App\Http\Controllers\RealtimeController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\Pendaki\PendakiProfileController;

// ADMIN CONTROLLERS
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PendakiManagementController;
use App\Http\Controllers\Admin\ReservasiManagementController;
use App\Http\Controllers\Admin\BlacklistManagementController;
use App\Http\Controllers\Admin\BeritaManagementController;
use App\Http\Controllers\Admin\ReservasiHistoryController;
use App\Http\Controllers\Admin\KuotaManagementController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\KuotaController as PublicKuotaController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/kuota-today', [PublicKuotaController::class, 'getToday']);
Route::get('/kuota-pendakian', [PublicKuotaController::class, 'index'])->name('kuota.index');

Route::view('/peraturan-tatatertib', 'pages.peraturan')->name('peraturan.tatatertib');
Route::view('/panduan-booking', 'pages.panduan-booking')->name('panduan.reservasi');
Route::view('/panduan-registrasi', 'pages.panduan-registrasi')->name('panduan.registrasi');
Route::view('/peta-pendakian', 'pages.peta-pendakian')->name('peta.pendakian');

Route::get('/berita', [BeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{id}', [BeritaController::class, 'show'])->name('berita.show');

Route::get('/blacklist', [BlacklistController::class, 'index'])->name('blacklist.index');
Route::get('/realtime-data', [RealtimeController::class, 'realtimeData'])->name('realtime.data');

/*
|--------------------------------------------------------------------------
| Auth Tamu
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [RegistrasiController::class, 'create'])->name('register');
    Route::post('/register', [RegistrasiController::class, 'store'])->name('register.store');

    // Lupa password berdasarkan email terdaftar
    Route::view('/forgot-password', 'auth.forgot')->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('password.email');
});

/*
|--------------------------------------------------------------------------
| Logout (Auth Only)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->post('/logout', [AuthController::class, 'logout'])->name('logout');
// Tambahan untuk memudahkan logout via link GET (mis. dari navbar)
Route::middleware('auth')->get('/logout', [AuthController::class, 'logout']);

/*
|--------------------------------------------------------------------------
| Pendaki Routes (Auth)
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        return redirect()->route('profil.show');
    })->name('dashboard');

    // Profil Pendaki
    Route::get('/profil', [PendakiProfileController::class, 'show'])->name('profil.show');
    Route::put('/profil', [PendakiProfileController::class, 'update'])->name('profil.update');

    // Pendakian (middleware verified.pendaki)
    Route::prefix('reservasi')->group(function () {
        Route::get('/', [ReservasiController::class, 'index'])->name('reservasi.index');
        Route::get('/create', [ReservasiController::class, 'create'])->name('reservasi.create');
        Route::post('/', [ReservasiController::class, 'store'])->name('reservasi.store');
        Route::get('/{reservasi}/pembayaran', [ReservasiController::class, 'pembayaran'])->whereNumber('reservasi')->name('reservasi.pembayaran');
        Route::put('/{reservasi}/pembayaran', [ReservasiController::class, 'updatePembayaran'])->whereNumber('reservasi')->name('reservasi.pembayaran.update');
        Route::get('/{reservasi}/laporan', [ReservasiController::class, 'laporan'])->whereNumber('reservasi')->name('reservasi.laporan');
        Route::put('/{reservasi}/laporan', [ReservasiController::class, 'updateLaporan'])->whereNumber('reservasi')->name('reservasi.laporan.update');
        Route::put('/{reservasi}/status', [ReservasiController::class, 'updateStatusMendaki'])->whereNumber('reservasi')->name('reservasi.status');
        Route::put('/{reservasi}/cancel', [ReservasiController::class, 'cancel'])->whereNumber('reservasi')->name('reservasi.cancel');
        Route::get('/{reservasi}/print', [ReservasiController::class, 'print'])->whereNumber('reservasi')->name('reservasi.print');
    });
});

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->as('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Reservasi management
        Route::prefix('reservasi')->name('reservasi.')->group(function () {
            Route::get('/', [ReservasiManagementController::class, 'index'])->name('index');
            Route::get('/{reservasi}', [ReservasiManagementController::class, 'show'])->name('show');
            Route::put('/{reservasi}/status', [ReservasiManagementController::class, 'updateStatus'])->name('update.status');
            Route::delete('/{reservasi}', [ReservasiManagementController::class, 'destroy'])->name('destroy');
            Route::get('/export/pdf', [ReservasiManagementController::class, 'exportPdf'])->name('export.pdf');
            Route::get('/export/excel', [ReservasiManagementController::class, 'exportExcel'])->name('export.excel');
        });

        // Riwayat Pendakian (status selesai)
        Route::get('/riwayat-reservasi', [ReservasiHistoryController::class, 'index'])->name('reservasi.history');
        Route::get('/riwayat-reservasi/{reservasi}', [ReservasiHistoryController::class, 'show'])->name('reservasi.history.show');

        // Pendaki Management
        Route::get('/pendaki', [PendakiManagementController::class, 'index'])->name('pendaki.index');
        Route::put('/pendaki/{pendaki}/verify', [PendakiManagementController::class, 'verify'])->name('pendaki.verify');
        Route::put('/pendaki/{pendaki}/reject', [PendakiManagementController::class, 'reject'])->name('pendaki.reject');
        Route::delete('/pendaki/{pendaki}', [PendakiManagementController::class, 'destroy'])->name('pendaki.destroy');

        // Blacklist
        Route::resource('/blacklist', BlacklistManagementController::class)
            ->only(['index', 'create', 'store', 'destroy'])
            ->parameters(['blacklist' => 'pendaki']);
        Route::post('/blacklist/{pendaki}/cabut', [BlacklistManagementController::class, 'destroy'])
            ->name('blacklist.cabut');

        // Berita
        Route::resource('/berita', BeritaManagementController::class)
            ->names('berita')
            ->parameters(['berita' => 'berita']);

        // Kuota Pendakian
        Route::get('/kuota', [KuotaManagementController::class, 'index'])->name('kuota.index');
        Route::post('/kuota', [KuotaManagementController::class, 'store'])->name('kuota.store');

        // Admin Management
        Route::get('/admins', [AdminUserController::class, 'index'])->name('admins.index');
        Route::get('/admins/create', [AdminUserController::class, 'create'])->name('admins.create');
        Route::post('/admins', [AdminUserController::class, 'store'])->name('admins.store');
        Route::get('/admins/{admin}/edit', [AdminUserController::class, 'edit'])->name('admins.edit');
        Route::put('/admins/{admin}', [AdminUserController::class, 'update'])->name('admins.update');
        Route::delete('/admins/{admin}', [AdminUserController::class, 'destroy'])->name('admins.destroy');
    });
