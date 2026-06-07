<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

class FilmTerfavoriteController extends Controller
{
    public function index()
    {
        // LOGIKA MENGAMBIL TOP 5 FILM DARI DATABASE:
        $films = Transaction::select('movie_title', DB::raw('COUNT(id) as qty'), DB::raw('SUM(total_price) as revenue'))
            ->whereIn('status', ['success', 'lunas'])
            ->groupBy('movie_title')
            ->orderBy('qty', 'DESC')
            ->limit(5)
            ->get();

        $dataFilm = []; 
        
        foreach ($films as $index => $film) {
            
            // ==========================================
            // LOGIKA PENCARIAN GAMBAR CERDAS (AUTO-DETECT EXTENSION)
            // ==========================================
            $namaFilm = $film->movie_title;
            $posterUrl = ''; // Default kosong

            // Sistem akan mengecek langsung ke folder public/images
            // Apakah ada file dengan ekstensi .jpg, .png, atau .jpeg
            if (file_exists(public_path('images/' . $namaFilm . '.jpg'))) {
                $posterUrl = asset('images/' . $namaFilm . '.jpg');
            } elseif (file_exists(public_path('images/' . $namaFilm . '.png'))) {
                $posterUrl = asset('images/' . $namaFilm . '.png');
            } elseif (file_exists(public_path('images/' . $namaFilm . '.jpeg'))) {
                $posterUrl = asset('images/' . $namaFilm . '.jpeg');
            } else {
                // Jika foto benar-benar tidak ditemukan, pakai gambar placeholder sementara
                $posterUrl = 'https://via.placeholder.com/300x450/161616/ff8c00?text=' . urlencode($namaFilm);
            }

            // ==========================================
            // LOGIKA SINOPSIS & RATING DINAMIS
            // ==========================================
            $sinopsis = 'Saksikan keseruan aksi memukau dan pengalaman sinematik tak terlupakan dalam film "' . $film->movie_title . '" yang berhasil menduduki peringkat atas penjualan tiket terbanyak di Go-TIX minggu ini.';
            $rating = '4.' . (9 - $index); 

            $dataFilm[] = [
                'rank' => '#' . ($index + 1), 
                'title' => $film->movie_title,
                'qty' => number_format($film->qty, 0, ',', '.'), 
                'revenue' => 'Rp ' . number_format($film->revenue, 0, ',', '.'),
                'admin' => 'Sistem Go-TIX', 
                
                'poster' => $posterUrl,
                'synopsis' => $sinopsis,
                'rating' => $rating
            ];
        }

        return view('admin.filmterfavorite', compact('dataFilm'));
    }
}