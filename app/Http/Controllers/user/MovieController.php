<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth; // // Wajib untuk sistem login
use App\Models\Profile; // // Wajib untuk mengambil data dari tabel profiles

class MovieController extends Controller
{
    public function index(Request $request)
    {
        // // Mencari data profil di database berdasarkan ID user yang sedang login
        $profile = Profile::where('user_id', Auth::id())->first();

        // // Baris 12-15: Mengambil data langsung dari tabel Profile agar tidak nge-bug
        // // Menggunakan null-safe operator (?->) agar tidak error jika profil belum diisi
        $user = [
            'name' => $profile?->nama_lengkap ?? 'Amru Iqbal', // // Mengambil kolom nama_lengkap
            'domisili' => $profile?->domisili ?? 'Semarang',   // // Mengambil kolom domisili
            'foto' => $profile?->foto_profil                   // // Mengambil path foto untuk pojok kanan atas
        ];

        // // Daftar film lengkap yang sudah kamu siapkan aset gambarnya
        $movies = [
            [
                'title' => 'Aladdin',
                'image' => 'Aladin.jpg',
                'rating' => '4.5',
                'summary' => 'Petualangan pemuda jalanan menemukan lampu ajaib dan jin yang mengubah hidupnya.'
            ],
            [
                'title' => 'Aquaman',
                'image' => 'Aquaman.jpg',
                'rating' => '4.6',
                'summary' => 'Pewaris tahta Atlantis harus melangkah maju untuk memimpin rakyatnya dan menyelamatkan dunia.'
            ],
            [
                'title' => 'Avengers Endgame',
                'image' => 'Avanger End Game.jpg',
                'rating' => '4.8',
                'summary' => 'Pertarungan pamungkas para pahlawan bumi melawan Thanos yang epik.'
            ],
            [
                'title' => 'Avatar: The Last Airbender',
                'image' => 'Avatar Tha Last Bender.jpg',
                'rating' => '4.7',
                'summary' => 'Perjalanan Aang untuk menguasai empat elemen dan mengalahkan penguasa api.'
            ],
            [
                'title' => 'Avatar: The Way Of Water',
                'image' => 'Avatar The Way Of Water.jpg',
                'rating' => '4.8',
                'summary' => 'Kembali ke Pandora untuk melindungi keluarga dan lautan yang sakral.'
            ],
            [
                'title' => 'Captain Marvel',
                'image' => 'Captain Marvel.jpg',
                'rating' => '4.5',
                'summary' => 'Kisah asal usul salah satu pahlawan terkuat di alam semesta.'
            ],
            [
                'title' => 'Doctor Strange',
                'image' => 'Doctor Strange.jpg',
                'rating' => '4.6',
                'summary' => 'Membuka gerbang dimensi yang penuh dengan kegilaan dan ancaman baru.'
            ],
            [
                'title' => 'Frozen II',
                'image' => 'Frozen II.jpg',
                'rating' => '4.7',
                'summary' => 'Elsa dan Anna mencari asal usul kekuatan sihir ke hutan ajaib yang tersembunyi.'
            ],
            [
                'title' => 'Frozen',
                'image' => 'Frozen.jpg',
                'rating' => '4.8',
                'summary' => 'Kisah dua saudari yang berusaha menyelamatkan kerajaan dari musim dingin abadi.'
            ],
            [
                'title' => 'Jumanji',
                'image' => 'Jumanji.jpg',
                'rating' => '4.7',
                'summary' => 'Petualangan mematikan di dalam dunia game virtual yang tak tertebak.'
            ],
            [
                'title' => 'Jumbo',
                'image' => 'Jumbo.jpg',
                'rating' => '4.4',
                'summary' => 'Animasi tentang persahabatan dan petualangan seru yang menghangatkan hati.'
            ],
            [
                'title' => 'The Batman',
                'image' => 'The Batman.jpg',
                'rating' => '4.9',
                'summary' => 'Pembalasan dendam sang ksatria kegelapan di kota Gotham yang penuh korupsi.'
            ],
            [
                'title' => 'War Lord',
                'image' => 'War Lord.jpg',
                'rating' => '4.3',
                'summary' => 'Kisah pertempuran epik dan intrik perebutan kekuasaan yang menegangkan.'
            ]
        ];

        // // Mengarahkan ke file berandauser.blade.php di dalam folder resources/views/user/
        return view('user.berandauser', compact('movies', 'user'));
    }
}