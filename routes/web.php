<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- IMPORT CONTROLLER SESUAI FOLDER BARU ---

// Kelompok Auth (Untuk urusan Login & Register)
use App\Http\Controllers\Auth\AuthController;

// Kelompok Admin (Untuk halaman-halaman Dashboard Admin)
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\GrafikBookingController;
use App\Http\Controllers\Admin\PenjualanController;

// Tambahan Controller Admin untuk fitur Favorites
use App\Http\Controllers\Admin\FilmTerfavoriteController;
use App\Http\Controllers\Admin\MakananTerfavoriteController;
use App\Http\Controllers\Admin\KursiTerfavoriteController;

// Kelompok User (Untuk halaman utama aplikasi dari sisi pembeli)
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\MovieController;
use App\Http\Controllers\User\CheckoutController;

// --- Rute Akses Utama (Root URL) ---
Route::get('/', function () {
    if (Auth::check()) {
        $adminEmails = [
            'amruiqbal@gmail.com',
            'agungslamet@gmail.com',
            'masucup@gmail.com',
            'gilangyuda@gmail.com',
            'saifilmubarok@gmail.com',
            'brilianniko@gmail.com'
        ];

        if (in_array(Auth::user()->email, $adminEmails)) {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('berandauser'); 
    }
    return redirect()->route('login');
});

// --- Rute Autentikasi (Folder Auth) ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post'); 
    
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post'); 
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- Rute yang Membutuhkan Login (Middleware Auth) ---
Route::middleware(['auth'])->group(function () {
    
    // --- Kelompok Rute User ---
    Route::get('/setup-profile', [UserController::class, 'create'])->name('profile.setup');
    Route::post('/setup-profile', [UserController::class, 'store'])->name('profile.store');
    Route::get('/berandauser', [MovieController::class, 'index'])->name('berandauser');
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');
    Route::get('/receipt/{id}', [CheckoutController::class, 'receipt'])->name('receipt');

    // --- Kelompok Rute Admin ---
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/grafik-booking', [GrafikBookingController::class, 'index'])->name('admin.grafik');
        Route::get('/penjualan', [PenjualanController::class, 'index'])->name('admin.penjualan');
        
        Route::get('/film-favorite', [FilmTerfavoriteController::class, 'index'])->name('admin.film');
        Route::get('/kursi-favorite', [KursiTerfavoriteController::class, 'index'])->name('admin.kursi');
        Route::get('/makanan-favorite', [MakananTerfavoriteController::class, 'index'])->name('admin.makanan');
    });

});