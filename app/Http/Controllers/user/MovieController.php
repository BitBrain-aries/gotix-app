<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\Profile;

class MovieController extends Controller
{
    // URL dasar Backend API (Port 8000)
    private string $apiUrl = 'http://127.0.0.1:8000/api';

    /**
     * Tampilkan katalog film utama (Beranda User)
     */
    public function index(Request $request)
    {
        // 1. Ambil data profil user dari database lokal client (gotix-app)
        $profile = Profile::where('user_id', Auth::id())->first();

        $user = [
            'name'     => $profile?->nama_lengkap ?? Auth::user()->name ?? 'Amru Iqbal',
            'domisili' => $profile?->domisili ?? 'Semarang',
            'foto'     => $profile?->foto_profil
        ];

        // 2. Ambil token API dari session user
        $token = session('api_token');
        $movies = [];

        try {
            // Memanggil endpoint GET /api/movies di backend gotix-api
            // Data 13 film (Aladdin, Aquaman, dll) ditarik otomatis dari database backend!
            $response = Http::acceptJson()
                ->withToken($token)
                ->get("{$this->apiUrl}/movies");

            if ($response->successful()) {
                $movies = $response->json('data') ?? [];
            }
        } catch (\Exception $e) {
            // Fallback jika backend mati / gagal terhubung
            $movies = [];
        }

        // 3. Kirim data film dari API dan data user ke view berandauser
        return view('user.berandauser', compact('movies', 'user'));
    }

    /**
     * Tampilkan detail satu film berdasarkan ID
     */
    public function show($id)
    {
        $token = session('api_token');
        $movie = null;

        try {
            // Memanggil endpoint GET /api/movies/{id} di backend
            $response = Http::acceptJson()
                ->withToken($token)
                ->get("{$this->apiUrl}/movies/{$id}");

            if ($response->successful()) {
                $movie = $response->json('data');
            }
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Gagal terhubung ke API backend.']);
        }

        if (!$movie) {
            abort(404, 'Film tidak ditemukan');
        }

        // Kirim data detail film ke view detail movie
        return view('user.detailmovie', compact('movie'));
    }
}