<?php

namespace App\Http\Controllers\Auth; // Perbaikan kecil: huruf A kapital disesuaikan dengan standar folder Laravel
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Profile; // Pastikan import model Profile

class AuthController extends Controller
{
    // Daftar email admin agar konsisten digunakan di register & login
    private $adminEmails = [
        'amruiqbal@gmail.com',
        'agungslamet@gmail.com',
        'masucup@gmail.com',
        'gilangyuda@gmail.com', 
        'saifilmubarok@gmail.com', 
        'brilianniko@gmail.com'
    ];

    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        // Validasi tetap menggunakan nama_lengkap sesuai sinkronisasi database
        $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'nama_lengkap' => $request->nama_lengkap, 
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // LOGIKA REDIRECT: Jika admin, arahkan ke dashboard admin
        if (in_array($user->email, $this->adminEmails)) {
            // Edit: arahkan ke admin.dashboard
            return redirect()->route('admin.dashboard');
        }

        // Langsung menuju form data diri (Setup Profile) untuk user biasa
        return redirect()->route('profile.setup');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // =========================================================
        // LOGIC KHUSUS ADMIN: Cek password wajib 12345678
        // =========================================================
        if (in_array($request->email, $this->adminEmails)) {
            if ($request->password !== '12345678') {
                // Tolak kalau admin pakai password selain 12345678
                return back()->withErrors([
                    'email' => 'Khusus akses Tim Admin, password harus 12345678 broo!',
                ])->onlyInput('email');
            }
        }
        // =========================================================

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // 1. Cek apakah email yang login ada di daftar admin
            if (in_array($request->email, $this->adminEmails)) {
                // Edit: Arahkan ke route admin yang baru kita buat
                return redirect()->route('admin.dashboard');
            }

            // 2. Cek apakah user biasa sudah mengisi data diri di tabel profiles
            $hasProfile = Profile::where('user_id', Auth::id())->exists();
            
            if (!$hasProfile) {
                return redirect()->route('profile.setup');
            }

            // Jika sudah punya profil, baru boleh ke Beranda Go-TIX
            return redirect()->route('berandauser');
        }

        return back()->withErrors([
            'email' => 'Email atau password salah broo.',
        ])->onlyInput('email');
    }

    // // =========================================================
    // // TAMBAHAN & PERBAIKAN LOGIC LOGOUT (AGAR REDIRECT MULUS)
    // // =========================================================
    public function logout(Request $request)
    {
        // // 1. Proses mengeluarkan user dari sistem auth
        Auth::logout();
        
        // // 2. Menghapus (invalidate) semua memori session agar aman dan tidak bisa di-back
        $request->session()->invalidate();
        
        // // 3. Membuat token CSRF baru demi keamanan dari serangan hacker
        $request->session()->regenerateToken();

        // // 4. Redirect (lempar) kembali ke halaman login dengan membawa pesan sukses
        return redirect('/login')->with('success', 'Sip broo! Lo udah berhasil keluar dari aplikasi.');
    }
}