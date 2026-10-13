<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// --- IMPORT CONTROLLER ---
use App\Http\Controllers\Auth\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\GrafikBookingController;
use App\Http\Controllers\Admin\PenjualanController;
// Admin Favorite Controllers
use App\Http\Controllers\Admin\FilmTerfavoriteController;
use App\Http\Controllers\Admin\MakananTerfavoriteController;
use App\Http\Controllers\Admin\KursiTerfavoriteController;

// User Controllers (Pastikan menggunakan folder 'user' huruf kecil)
use App\Http\Controllers\user\UserController;
use App\Http\Controllers\user\MovieController;
use App\Http\Controllers\user\CheckoutController;
use App\Http\Controllers\user\TransactionController;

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

// --- Rute Autentikasi ---
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// --- Rute yang Membutuhkan Login ---
Route::middleware(['auth'])->group(function () {

    // Kelompok Rute User
    Route::get('/setup-profile', [UserController::class, 'create'])->name('profile.setup');
    Route::post('/setup-profile', [UserController::class, 'store'])->name('profile.store');
    Route::get('/berandauser', [MovieController::class, 'index'])->name('berandauser');

    // Rute Checkout & Transaksi
    Route::post('/checkout/process', [CheckoutController::class, 'process'])->name('checkout.process');

    // Fallback: jika /checkout/process diakses lewat GET (refresh, redirect setelah login,
    // atau URL diketik manual), arahkan kembali ke beranda agar tidak muncul error 405.
    Route::get('/checkout/process', function () {
        return redirect()
            ->route('berandauser')
            ->with('error', 'Silakan pilih film dan kursi terlebih dahulu untuk melakukan checkout.');
    });

    Route::get('/receipt/{id}', [CheckoutController::class, 'receipt'])->name('receipt');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/{id}', [TransactionController::class, 'show'])->name('transactions.show');

    // Kelompok Rute Admin
    Route::prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
        Route::get('/grafik-booking', [GrafikBookingController::class, 'index'])->name('admin.grafik');
        Route::get('/penjualan', [PenjualanController::class, 'index'])->name('admin.penjualan');

        Route::get('/film-favorite', [FilmTerfavoriteController::class, 'index'])->name('admin.film');
        Route::get('/kursi-favorite', [KursiTerfavoriteController::class, 'index'])->name('admin.kursi');
        Route::get('/makanan-favorite', [MakananTerfavoriteController::class, 'index'])->name('admin.makanan');
    });

});