<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

// ============================
// 🏠 ROUTE UNTUK USER / PUBLIK
// ============================
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DataDiriController;
use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PageController;


// Halaman statis
Route::get('/', [PageController::class, 'beranda'])->name('beranda');
Route::get('/data-diri', [PageController::class, 'dataDiri'])->name('data-diri');
Route::get('/kontak', [PageController::class, 'kontak'])->name('kontak');
// CRUD untuk tabel aktivitas
Route::resource('aktivitas', AktivitasController::class);


Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/data-diri', [DataDiriController::class, 'index'])->name('data-diri');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');

// CRUD Aktivitas (Public/User)
Route::resource('aktivitas', AktivitasController::class)->names([
    'index'   => 'aktivitas.index',
    'create'  => 'aktivitas.create',
    'store'   => 'aktivitas.store',
    'edit'    => 'aktivitas.edit',
    'update'  => 'aktivitas.update',
    'destroy' => 'aktivitas.destroy',
]);


// ============================
// 🔐 ROUTE UNTUK ADMIN
// ============================
use App\Http\Controllers\Admin\Auth\LoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;

Route::prefix('admin')->name('admin.')->group(function () {
    // Halaman login admin
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->name('login.submit');

    // Logout admin
    Route::post('/logout', function (Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login')->with('success', 'Anda telah logout.');
    })->name('logout');

    // Halaman admin dengan middleware (hanya untuk admin login)
    Route::middleware([\App\Http\Middleware\Authenticate::class])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // CRUD user oleh admin
        Route::resource('users', UserController::class)->names([
            'index'   => 'users.index',
            'create'  => 'users.create',
            'store'   => 'users.store',
            'edit'    => 'users.edit',
            'update'  => 'users.update',
            'destroy' => 'users.destroy',
        ]);
    });
});
