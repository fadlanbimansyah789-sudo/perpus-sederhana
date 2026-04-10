<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\UlasanController;

Route::get('/', function () {
    $bukus = \App\Models\Buku::with(['kategori', 'ulasans'])
        ->where('stok', '>', 0)
        ->latest()
        ->take(8)
        ->get();
    return view('landing', compact('bukus'));
});

// About Page
Route::get('/about', function () {
    return view('about');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

Route::get('/signup', [AuthController::class, 'showRegister'])->name('register');
Route::post('/signup', [AuthController::class, 'register'])->name('register.post');

Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard Routes (Protected)
Route::middleware('auth')->group(function () {
    // Dashboard Admin
    Route::get('/dashboard/admin', function() {
        if (Auth::user()->role !== 'admin') {
            return redirect('/dashboard/' . Auth::user()->role);
        }
        return app(DashboardController::class)->admin();
    });

    // Dashboard Petugas
    Route::get('/dashboard/petugas', function() {
        if (Auth::user()->role !== 'petugas') {
            return redirect('/dashboard/' . Auth::user()->role);
        }
        return app(DashboardController::class)->petugas();
    });

    // Dashboard User
    Route::get('/dashboard/user', function() {
        if (Auth::user()->role !== 'user') {
            return redirect('/dashboard/' . Auth::user()->role);
        }
        return app(DashboardController::class)->user();
    });

    // User Routes
    Route::prefix('user')->group(function () {
        Route::get('/katalog', [App\Http\Controllers\UserProfileController::class, 'katalog']);
        Route::post('/pinjam-buku', [App\Http\Controllers\UserProfileController::class, 'pinjamBuku']);
        Route::post('/ajukan-pengembalian/{id}', [App\Http\Controllers\UserProfileController::class, 'ajukanPengembalian']);
        Route::get('/profil', [App\Http\Controllers\UserProfileController::class, 'profil']);
        Route::put('/profil', [App\Http\Controllers\UserProfileController::class, 'updateProfil']);
        Route::get('/pengajuan', [App\Http\Controllers\UserProfileController::class, 'pengajuan']);
        Route::get('/riwayat', [App\Http\Controllers\UserProfileController::class, 'riwayat']);
        Route::get('/notifikasi', [App\Http\Controllers\UserProfileController::class, 'notifikasi']);
        Route::get('/pengaturan', [App\Http\Controllers\UserProfileController::class, 'pengaturan']);
        Route::put('/pengaturan', [App\Http\Controllers\UserProfileController::class, 'updatePengaturan']);
        Route::get('/ulasan', [App\Http\Controllers\UserProfileController::class, 'ulasan']);
        Route::post('/ulasan', [App\Http\Controllers\UserProfileController::class, 'storeUlasan']);
        Route::put('/ulasan/{id}', [App\Http\Controllers\UserProfileController::class, 'updateUlasan']);
        Route::delete('/ulasan/{id}', [App\Http\Controllers\UserProfileController::class, 'destroyUlasan']);
    });

    // Admin & Petugas Routes (Shared Access)
    Route::prefix('admin')->group(function () {
        
        // Buku Routes
        Route::get('/buku', [BukuController::class, 'index']);
        Route::post('/buku', [BukuController::class, 'store']);
        Route::put('/buku/{buku}', [BukuController::class, 'update']);
        Route::delete('/buku/{buku}', [BukuController::class, 'destroy']);
        
        // Kategori Routes
        Route::get('/kategori', [KategoriController::class, 'index']);
        Route::post('/kategori', [KategoriController::class, 'store']);
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update']);
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy']);
        
        // User Routes
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        
        // Petugas Routes (Admin Only)
        Route::get('/petugas', [UserController::class, 'petugas']);
        Route::post('/petugas', [UserController::class, 'store']);
        Route::put('/petugas/{user}', [UserController::class, 'update']);
        Route::delete('/petugas/{user}', [UserController::class, 'destroy']);
        
        // Peminjaman Routes
        Route::get('/peminjaman', [PeminjamanController::class, 'index']);
        Route::post('/peminjaman', [PeminjamanController::class, 'store']);
        Route::post('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan']);
        Route::post('/peminjaman/{id}/approve', [PeminjamanController::class, 'approvePeminjaman']);
        Route::post('/peminjaman/{id}/reject', [PeminjamanController::class, 'rejectPeminjaman']);
        Route::post('/peminjaman/{id}/approve-pengembalian', [PeminjamanController::class, 'approvePengembalian']);
        Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy']);
        
        // Pengembalian Routes
        Route::get('/pengembalian', [PeminjamanController::class, 'pengembalian']);
        
        // Ulasan Routes
        Route::get('/ulasan', [UlasanController::class, 'index']);
        Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy']);
        
        // Laporan Routes
        Route::get('/laporan', [PeminjamanController::class, 'laporan']);
    });

    // Petugas Routes (Same functionality as admin but different URL)
    Route::prefix('petugas')->group(function () {
        
        // Buku Routes
        Route::get('/buku', [BukuController::class, 'index']);
        Route::post('/buku', [BukuController::class, 'store']);
        Route::put('/buku/{buku}', [BukuController::class, 'update']);
        Route::delete('/buku/{buku}', [BukuController::class, 'destroy']);
        
        // Kategori Routes
        Route::get('/kategori', [KategoriController::class, 'index']);
        Route::post('/kategori', [KategoriController::class, 'store']);
        Route::put('/kategori/{kategori}', [KategoriController::class, 'update']);
        Route::delete('/kategori/{kategori}', [KategoriController::class, 'destroy']);
        
        // User Routes
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::put('/users/{user}', [UserController::class, 'update']);
        Route::delete('/users/{user}', [UserController::class, 'destroy']);
        
        // Peminjaman Routes
        Route::get('/peminjaman', [PeminjamanController::class, 'index']);
        Route::post('/peminjaman', [PeminjamanController::class, 'store']);
        Route::post('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan']);
        Route::post('/peminjaman/{id}/approve', [PeminjamanController::class, 'approvePeminjaman']);
        Route::post('/peminjaman/{id}/reject', [PeminjamanController::class, 'rejectPeminjaman']);
        Route::post('/peminjaman/{id}/approve-pengembalian', [PeminjamanController::class, 'approvePengembalian']);
        Route::delete('/peminjaman/{peminjaman}', [PeminjamanController::class, 'destroy']);
        
        // Pengembalian Routes
        Route::get('/pengembalian', [PeminjamanController::class, 'pengembalian']);
        
        // Ulasan Routes
        Route::get('/ulasan', [UlasanController::class, 'index']);
        Route::delete('/ulasan/{ulasan}', [UlasanController::class, 'destroy']);
        
        // Laporan Routes
        Route::get('/laporan', [PeminjamanController::class, 'laporan']);
    });
});
