<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect('/login');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('auth.register');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');

Route::view('/antrian', 'pages.antrian')->name('user.antrian');

// API untuk masyarakat
Route::get('/api/antrian', [AntrianController::class, 'index']);
Route::post('/api/antrian', [AntrianController::class, 'store']);

Route::prefix('admin')->group(function () {
    Route::view('/', 'admin.index')->name('admin.dashboard');
    Route::view('/users', 'admin.users')->name('admin.users.page');
    Route::view('/layanan', 'admin.layanan')->name('admin.layanan.page');
    Route::view('/antrian', 'admin.antrian')->name('admin.antrian.page');
    
    Route::get('/api/dashboard', [AdminController::class, 'getDashboardData']);

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::post('/laporan/generate', [LaporanController::class, 'generate'])->name('laporan.generate');
    Route::get('/laporan/preview/{laporan_id}', [LaporanController::class, 'preview'])->name('laporan.preview');
    Route::get('/laporan/export/filter', [LaporanController::class, 'exportFilter'])->name('laporan.export.filter');

    // API untuk pengguna
    Route::get('/api/users', [UserController::class, 'index']);
    Route::get('/api/users/{id}', [UserController::class, 'show']);
    Route::post('/api/users', [UserController::class, 'store']);
    Route::put('/api/users/{id}', [UserController::class, 'update']);
    Route::delete('/api/users/{id}', [UserController::class, 'destroy']);

    // API untuk layanan
    Route::get('/api/layanan', [LayananController::class, 'getAll']);
    Route::get('/api/layanan/{id}', [LayananController::class, 'show']);
    Route::post('/api/layanan', [LayananController::class, 'store']);
    Route::put('/api/layanan/{id}', [LayananController::class, 'update']);
    Route::delete('/api/layanan/{id}', [LayananController::class, 'destroy']);

    // API untuk antrian
    Route::get('/api/antrian', [AntrianController::class, 'index']);
    Route::get('/api/antrian/{id}', [AntrianController::class, 'show']);
    Route::post('/api/antrian', [AntrianController::class, 'store']);
    Route::put('/api/antrian/{id}', [AntrianController::class, 'update']);
    Route::delete('/api/antrian/{id}', [AntrianController::class, 'destroy']);
    Route::post('/api/antrian/next', [AntrianController::class, 'nextQueue']);

});
