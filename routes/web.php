<?php
use App\Http\Controllers\KelulusanController;
use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

// Halaman utama siswa
Route::get('/', [KelulusanController::class, 'index'])->name('home');
Route::post('/cek', [KelulusanController::class, 'cek'])->name('cek');

// Admin
Route::get('/admin/login', [AdminController::class, 'loginForm'])->name('login');
Route::post('/admin/login', [AdminController::class, 'login']);
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/siswa', [AdminController::class, 'simpanSiswa'])->name('siswa.simpan');
    Route::delete('/siswa/{id}', [AdminController::class, 'hapusSiswa'])->name('siswa.hapus');
    Route::post('/jadwal', [AdminController::class, 'simpanJadwal'])->name('jadwal.simpan');
});