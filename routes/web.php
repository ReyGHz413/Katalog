<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Models\Foto;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\FotoController;
use App\Http\Controllers\KomentarController;

// Guest Routes (Hanya bisa diakses sebelum login) 
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Protected Routes (Harus login dulu) 
Route::middleware('auth')->group(function () {
    
    // 1. Dashboard USER (Tampilan Katalog)
    Route::get('/dashboard', function () {
        $fotos = Foto::all(); 
        return view('dashboard', compact('fotos')); 
    })->name('dashboard');

    // 2. Dashboard ADMIN (Tampilan Kelola Data)
    Route::get('/admin/dashboard', function () {
        // Keamanan: Cek jika bukan admin, kembalikan ke dashboard user
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard');
        }
        $fotos = Foto::all(); 
        return view('admin.dashboard', compact('fotos')); 
    })->name('admin.dashboard');

    // 3. Resource Routes untuk Foto (Tambah, Edit, Hapus)
    Route::get('/foto/create', [FotoController::class, 'create'])->name('foto.create');
    Route::post('/foto/store', [FotoController::class, 'store'])->name('foto.store');
    Route::get('/foto/{id}/edit', [FotoController::class, 'edit'])->name('foto.edit');
    Route::put('/foto/{id}', [FotoController::class, 'update'])->name('foto.update');
    Route::delete('/foto/{id}', [FotoController::class, 'destroy'])->name('foto.destroy');

    // TAMBAHKAN INI: Rute untuk halaman detail dan komentar
    Route::get('/foto/{id}/detail', [FotoController::class, 'show'])->name('foto.detail');
    Route::post('/foto/{fotoID}/komentar', [KomentarController::class, 'store'])->name('komentar.store');
    Route::delete('/komentar/{id}', [KomentarController::class, 'destroy'])->name('komentar.destroy');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});