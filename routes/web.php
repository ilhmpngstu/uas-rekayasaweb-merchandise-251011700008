<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MerchandiseController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;

// Halaman Frontend Publik (dapat diakses tanpa login)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog/{merchandise}', [HomeController::class, 'show'])->name('katalog.show');

// Autentikasi Manual (menggunakan tabel users: username & password)
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman Backend (wajib login)
Route::middleware('auth')->prefix('admin')->group(function () {
    Route::get('/dashboard', [MerchandiseController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/merchandise/export-pdf', [MerchandiseController::class, 'exportPdf'])->name('merchandise.export-pdf');
    Route::resource('merchandise', MerchandiseController::class);
});

// Fallback media storage jika symlink public/storage tidak tersedia (mis. Wasmer Edge)
Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim($path, '/');

    if (str_contains($cleanPath, '..') || ! Storage::disk('public')->exists($cleanPath)) {
        abort(404);
    }

    return Storage::disk('public')->response($cleanPath);
})->where('path', '.*');
