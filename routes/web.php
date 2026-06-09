<?php

use App\Http\Controllers\WaifuController;
use Illuminate\Support\Facades\Route;

// Jika ketik alamat utama (http://127.0.0.1:8000), buka halaman blog utama
Route::get('/', [WaifuController::class, 'index'])->name('blog.index');

// Jika ketik alamat /admin (http://127.0.0.1:8000/admin), buka halaman admin
Route::get('/admin', [WaifuController::class, 'admin'])->name('admin.index');

// Ini jalur khusus untuk memproses form saat klik tombol simpan waifu
Route::post('/admin', [WaifuController::class, 'store'])->name('admin.store');

Route::get('/admin/{id}/edit', [WaifuController::class, 'edit'])->name('admin.edit');
Route::put('/admin/{id}', [WaifuController::class, 'update'])->name('admin.update');
Route::delete('/admin/{id}', [WaifuController::class, 'destroy'])->name('admin.destroy');
Route::get('/waifu/{id}', [WaifuController::class, 'show'])->name('waifu.show');