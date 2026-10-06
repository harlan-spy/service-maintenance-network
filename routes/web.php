<?php
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TeknisiController;


/*
|--------------------------------------------------------------------------
| HOME / PUBLIC
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('home');
})->name('home');


/*
|--------------------------------------------------------------------------
| AUTH USER
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->name('login.store');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('register.store');


/*
|--------------------------------------------------------------------------
| AUTH ADMIN
|--------------------------------------------------------------------------
*/

Route::get('/admin/login', function () {
    return view('admin.login');
})->name('admin.login');

Route::post('/admin/login', [AuthController::class, 'adminLogin'])
    ->name('admin.login.store');


/*
|--------------------------------------------------------------------------
| AUTH TEKNISI
|--------------------------------------------------------------------------
*/

Route::get('/teknisi/login', function () {
    return view('teknisi.login');
})->name('teknisi.login');

Route::post('/teknisi/login', [AuthController::class, 'teknisiLogin'])
    ->name('teknisi.login.store');


/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


/*
|--------------------------------------------------------------------------
| USER
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard User
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [LaporanController::class, 'dashboard'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Buat Laporan
        |--------------------------------------------------------------------------
        */

        Route::get('/buat-laporan', function () {
            return view('user.buat-laporan');
        })->name('buat-laporan');

        Route::post('/buat-laporan', [LaporanController::class, 'store'])
            ->name('buat-laporan.store');


        /*
        |--------------------------------------------------------------------------
        | Laporan Saya
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan');


        /*
        |--------------------------------------------------------------------------
        | Detail Laporan
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan/{id}', [LaporanController::class, 'show'])
            ->name('detail-laporan');


        /*
        |--------------------------------------------------------------------------
        | Update Laporan
        |--------------------------------------------------------------------------
        */

        Route::put('/laporan/{id}', [LaporanController::class, 'update'])
            ->name('laporan.update');


        /*
        |--------------------------------------------------------------------------
        | Hapus Laporan
        |--------------------------------------------------------------------------
        */

        Route::delete('/laporan/{id}', [LaporanController::class, 'destroy'])
            ->name('laporan.destroy');


        /*
        |--------------------------------------------------------------------------
        | Profil
        |--------------------------------------------------------------------------
        */

        Route::get('/profil', function () {
            return view('user.profil');
        })->name('profil');

        Route::put('/profil', [UserController::class, 'update'])
            ->name('profil.update');
    });


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard Admin
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [LaporanController::class, 'adminDashboard'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Kelola Laporan
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan', [LaporanController::class, 'adminIndex'])
            ->name('laporan');


        /*
        |--------------------------------------------------------------------------
        | Detail Laporan
        |--------------------------------------------------------------------------
        */

        Route::get('/laporan/{id}', [LaporanController::class, 'adminShow'])
            ->name('detail-laporan');


        /*
        |--------------------------------------------------------------------------
        | Tugaskan Teknisi
        |--------------------------------------------------------------------------
        */

      Route::post(
    '/laporan/{id}/assign',
    [LaporanController::class, 'assignTechnician']
)->name('teknisi.assign');


        /*
        |--------------------------------------------------------------------------
        | Simpan Catatan Admin
        |--------------------------------------------------------------------------
        */

        Route::post(
            '/laporan/{id}/catatan',
            [LaporanController::class, 'saveAdminNote']
        )->name('laporan.save-note');


        /*
        |--------------------------------------------------------------------------
        | Teknisi
        |--------------------------------------------------------------------------
        */

        Route::get('/teknisi', [TeknisiController::class, 'index'])
            ->name('teknisi');

        Route::post('/teknisi', [TeknisiController::class, 'store'])
            ->name('teknisi.store');

        Route::get('/teknisi/{id}', [TeknisiController::class, 'show'])
            ->name('teknisi.detail');

        Route::put('/teknisi/{id}', [TeknisiController::class, 'update'])
            ->name('teknisi.update');

        Route::delete('/teknisi/{id}', [TeknisiController::class, 'destroy'])
            ->name('teknisi.destroy');


        /*
        |--------------------------------------------------------------------------
        | Pelanggan
        |--------------------------------------------------------------------------
        */

        Route::get('/pelanggan', function () {
            return view('admin.pelanggan');
        })->name('pelanggan');

       
    });


/*
|--------------------------------------------------------------------------
| TEKNISI
|--------------------------------------------------------------------------
|
| Semua halaman panel teknisi menggunakan prefix:
| /teknisi
|
| Dan nama route:
| teknisi.*
|
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])
    ->prefix('teknisi')
    ->name('teknisi.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard Teknisi
        |--------------------------------------------------------------------------
        | URL  : /teknisi/dashboard
        | Name : teknisi.dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [TeknisiController::class, 'dashboard'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | Tugas Saya
        |--------------------------------------------------------------------------
        | URL  : /teknisi/tugas
        | Name : teknisi.tugas
        |--------------------------------------------------------------------------
        */

        Route::get('/tugas', [TeknisiController::class, 'tugas'])
    ->name('tugas');

    Route::post('/tugas/{id}/selesai', [TeknisiController::class, 'selesaikanTugas'])
    ->name('tugas.selesai');

        /*
        |--------------------------------------------------------------------------
        | Riwayat
        |--------------------------------------------------------------------------
        | URL  : /teknisi/riwayat
        | Name : teknisi.riwayat
        |--------------------------------------------------------------------------
        */

        Route::get('/riwayat', [TeknisiController::class, 'riwayat'])
    ->name('riwayat');

        /*
        |--------------------------------------------------------------------------
        | Ganti Akun
        |--------------------------------------------------------------------------
        | URL  : /teknisi/akun
        | Name : teknisi.akun
        |--------------------------------------------------------------------------
        */

        Route::get('/akun', [TeknisiController::class, 'akun'])
    ->name('akun');
    });