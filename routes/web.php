<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\AntrianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\PengaduanController;

Route::get('/', function () {
    return redirect('/login');
});

Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');

Route::post('/register', [AuthController::class, 'register'])
    ->name('auth.register');

Route::post('/login', [AuthController::class, 'login'])
    ->name('auth.login');


// ROUTE MASYARAKAT
Route::middleware('auth')->group(function () {

    Route::view('/antrian', 'pages.antrian')
        ->name('user.antrian');

    // Antrian masyarakat
    Route::get('/api/layanan', [LayananController::class, 'getAll']);
    
    Route::get('/api/antrian', [AntrianController::class, 'index']);
    Route::post('/api/antrian', [AntrianController::class, 'store']);

    // Berkas masyarakat
    Route::get('/berkas', function () {
        return view('pages.berkas');
    })->middleware(['auth'])->name('user.berkas');
    Route::get('/api/berkas', [BerkasController::class, 'index']);
    Route::get('/api/berkas/{id}', [BerkasController::class, 'show']);

    // Pengaduan masyarakat
    Route::get('/pengaduan', function () {
        return view('pages.pengaduan');
    })->middleware(['auth'])->name('user.pengaduan');
    Route::get('/api/pengaduan', [PengaduanController::class, 'index']);
    Route::post('/api/pengaduan', [PengaduanController::class, 'store']);
    Route::get('/api/pengaduan/{id}', [PengaduanController::class, 'show']);
    Route::put('/api/pengaduan/{id}', [PengaduanController::class, 'update']);
    Route::delete('/api/pengaduan/{id}', [PengaduanController::class, 'destroy']);
});


// ROUTE ADMIN
Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->group(function () {

Route::view('/', 'admin.index')
    ->name('admin.dashboard');

Route::view('/users', 'admin.users')
    ->name('admin.users.page');

Route::view('/layanan', 'admin.layanan')
    ->name('admin.layanan.page');

Route::view('/antrian', 'admin.antrian')
    ->name('admin.antrian.page');

Route::view('/berkas', 'admin.berkas')
    ->name('admin.berkas.page');

Route::view('/pengaduan', 'admin.pengaduan')
    ->name('admin.pengaduan.page');


// Dashboard
Route::get('/api/dashboard', [
    AdminController::class,
    'getDashboardData'
]);


// Laporan
Route::get('/laporan', [
    LaporanController::class,
    'index'
])->name('laporan.index');

Route::post('/laporan/generate', [
    LaporanController::class,
    'generate'
])->name('laporan.generate');

Route::get('/laporan/preview/{laporan_id}', [
    LaporanController::class,
    'preview'
])->name('laporan.preview');

Route::get('/laporan/export/filter', [
    LaporanController::class,
    'exportFilter'
])->name('laporan.export.filter');


// USER
Route::get('/api/users', [
    UserController::class,
    'index'
]);

Route::get('/api/users/{id}', [
    UserController::class,
    'show'
]);

Route::post('/api/users', [
    UserController::class,
    'store'
]);

Route::put('/api/users/{id}', [
    UserController::class,
    'update'
]);

Route::delete('/api/users/{id}', [
    UserController::class,
    'destroy'
]);


// LAYANAN
Route::get('/api/layanan', [
    LayananController::class,
    'getAll'
]);

Route::get('/api/layanan/{id}', [
    LayananController::class,
    'show'
]);

Route::post('/api/layanan', [
    LayananController::class,
    'store'
]);

Route::put('/api/layanan/{id}', [
    LayananController::class,
    'update'
]);

Route::delete('/api/layanan/{id}', [
    LayananController::class,
    'destroy'
]);


// ANTRIAN
Route::get('/api/antrian', [
    AntrianController::class,
    'index'
]);

Route::get('/api/antrian/{id}', [
    AntrianController::class,
    'show'
]);

Route::post('/api/antrian', [
    AntrianController::class,
    'store'
]);

Route::put('/api/antrian/{id}', [
    AntrianController::class,
    'update'
]);

Route::delete('/api/antrian/{id}', [
    AntrianController::class,
    'destroy'
]);

Route::post('/api/antrian/next', [
    AntrianController::class,
    'nextQueue'
]);


// BERKAS
Route::get('/api/berkas', [
    BerkasController::class,
    'index'
]);

Route::get('/api/berkas/{id}', [
    BerkasController::class,
    'show'
]);

Route::post('/api/berkas', [
    BerkasController::class,
    'store'
]);

Route::put('/api/berkas/{id}', [
    BerkasController::class,
    'update'
]);

Route::delete('/api/berkas/{id}', [
    BerkasController::class,
    'destroy'
]);


// PENGADUAN
Route::get('/api/pengaduan', [
    PengaduanController::class,
    'index'
]);

Route::get('/api/pengaduan/{id}', [
    PengaduanController::class,
    'show'
]);
});

Route::post('/logout', function (Request $request) {

    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return response()->json([
        'success' => true,
        'message' => 'Logout berhasil'
    ]);

})->middleware('auth')->name('logout');