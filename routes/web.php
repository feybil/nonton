<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MovieController;
use App\Models\Movie;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| Web Routes - CineJoy
|--------------------------------------------------------------------------
*/

// Jalur Utama: Langsung lempar ke halaman Login
Route::get('/', function () { 
    return redirect()->route('login'); 
});

// --- WILAYAH GUEST (Belum Login) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    // Rute ini akan menjalankan logika 'Simpan & Redirect ke Login' di Controller
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// --- WILAYAH AUTH (Sudah Login) ---
Route::middleware('auth')->group(function () {
    
    // Dashboard: Menampilkan daftar film dengan fitur pencarian
    Route::get('/dashboard', function (Request $request) {
        $search = $request->query('search');
        $movies = Movie::when($search, function ($query) use ($search) {
            return $query->where('title', 'like', '%' . $search . '%');
        })->get();
        return view('dashboard', compact('movies'));
    })->name('dashboard');

    // Detail Film
    Route::get('/movie/{id}', function ($id) {
        $movie = Movie::findOrFail($id);
        return view('movie_detail', compact('movie'));
    })->name('movie.detail');

    // Profil Pengguna & Statistik Booking
    Route::get('/profile', function () {
        $user = Auth::user();
        $total = \App\Models\Booking::where('user_id', $user->id)->count();
        return view('profile', compact('user', 'total'));
    })->name('profile');

    // Fitur Pemesanan & Riwayat untuk User
    Route::get('/bookings', [BookingController::class, 'index'])->name('bookings.index');
    Route::get('/history', [BookingController::class, 'history'])->name('bookings.history');
    Route::post('/bookings', [BookingController::class, 'store'])->name('bookings.store');
    Route::get('/bookings/print/{id}', [BookingController::class, 'printTicket'])->name('bookings.print');

    // --- WILAYAH KHUSUS ADMIN ---
    // Saya ubah 'is_admin' menjadi 'admin' agar sesuai dengan ALIAS di bootstrap/app.php
    Route::middleware('admin')->group(function () {
        // Manajemen Data Film
        Route::get('/admin/movies', [MovieController::class, 'index'])->name('movies.manage');
        Route::post('/admin/movies', [MovieController::class, 'store'])->name('movies.store');
        Route::put('/admin/movies/{id}', [MovieController::class, 'update'])->name('movies.update');
        Route::delete('/admin/movies/{id}', [MovieController::class, 'destroy'])->name('movies.destroy');

        // Laporan Keuangan & Ekspor Data
        Route::get('/admin/report', [BookingController::class, 'report'])->name('admin.report');
        Route::get('/admin/report/pdf', [BookingController::class, 'printAllReport'])->name('admin.report.pdf');
        Route::get('/admin/export-excel', [BookingController::class, 'exportExcel'])->name('admin.export');
    });

    // Keluar dari Sistem
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});