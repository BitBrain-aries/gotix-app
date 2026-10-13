<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class FilmTerfavoriteController extends Controller
{
    // ✅ DITAMBAHKAN: katalog film (sama dengan daftar di halaman user).
    // Format: kunci (judul huruf kecil tanpa tanda ":") => [judul tampil, nama file poster, rating, sinopsis]
    // Dipakai karena judul di transaksi sering beda dengan nama file, contoh:
    // "Inside Out 2" => file "Inside Out II.jpg", "Big Hero 6" => file "Big Hero.jpg",
    // "Avatar: The Way of Water" => file "Avatar The Way of Water.jpg" (nama file tidak boleh memuat tanda ":").
    private array $katalog = [
        'aladin'                      => ['Aladin', 'Aladin.jpg', '4.7', 'Petualangan pemuda jalanan dan jin di lampu ajaib.'],
        'aquaman'                     => ['Aquaman', 'Aquaman.jpg', '4.8', 'Arthur Curry harus mewarisi tahta Atlantis.'],
        'avengers end game'           => ['Avengers End Game', 'Avengers End Game.jpg', '4.9', 'Pertarungan pamungkas pahlawan bumi melawan Thanos.'],
        'avatar the last air bender'  => ['Avatar: The Last Air bender', 'Avatar The Last Air bender.jpg', '4.6', 'Aang sang Avatar terakhir harus menguasai 4 elemen.'],
        'avatar the way of water'     => ['Avatar: The Way of Water', 'Avatar The Way of Water.jpg', '4.9', 'Keluarga Sully berjuang bertahan hidup di planet Pandora.'],
        'big hero 6'                  => ['Big Hero 6', 'Big Hero.jpg', '4.8', 'Hiro dan robot Baymax menyelamatkan kota San Fransokyo.'],
        'captain marvel'              => ['Captain Marvel', 'Captain Marvel.jpg', '4.5', 'Kisah Carol Danvers menjadi pahlawan terkuat di alam semesta.'],
        'doctor strange'              => ['Doctor Strange', 'Doctor Strange.jpg', '4.8', 'Penyihir agung melindungi bumi dari ancaman mistis.'],
        'finding dory'                => ['Finding Dory', 'Finding Dory.jpg', '4.7', 'Petualangan ikan pelupa Dory mencari keluarganya yang hilang.'],
        'frozen'                      => ['Frozen', 'Frozen.jpg', '4.8', 'Kisah Elsa dan kutukan es abadi di kerajaan Arendelle.'],
        'frozen ii'                   => ['Frozen II', 'Frozen II.jpg', '4.7', 'Perjalanan ke hutan ajaib mencari asal usul kekuatan Elsa.'],
        'inside out 2'                => ['Inside Out 2', 'Inside Out II.jpg', '4.9', 'Petualangan emosi Riley yang mulai beranjak remaja.'],
        'jumanji'                     => ['Jumanji', 'Jumanji.jpg', '4.6', 'Empat remaja tersedot ke dalam video game berbahaya.'],
        'jumbo'                       => ['Jumbo', 'Jumbo.jpg', '4.5', 'Kisah menyentuh gajah sirkus ajaib yang ingin terbang.'],
        'moana 2'                     => ['Moana 2', 'Moana 2.jpg', '4.8', 'Pelayaran baru Moana mengarungi ganasnya samudra pasifik.'],
        'spider-man no way home'      => ['Spider-Man: No Way Home', 'Spider-Man No Way Home.jpg', '4.9', 'Mantra multiverse yang membawa musuh lama kembali.'],
        'the batman'                  => ['The Batman', 'The Batman.jpg', '4.8', 'Pembalasan dendam ksatria kegelapan di kota Gotham.'],
        'war lord'                    => ['War Lord', 'War Lord.jpg', '4.6', 'Pertempuran epik memperebutkan kekuasaan tertinggi dinasti.'],
        'zootopia'                    => ['Zootopia', 'Zootopia.jpg', '4.8', 'Kelinci polisi dan rubah penipu memecahkan misteri kota besar.'],
    ];

    // ✅ DITAMBAHKAN: menyamakan penulisan judul ("Spider-Man: No Way Home" dan "Spider-Man No Way Home" dianggap film yang sama)
    private function kunci(string $judul): string
    {
        $bersih = preg_replace('/\s+/', ' ', str_replace(':', '', $judul));
        return mb_strtolower(trim($bersih));
    }

    // ✅ DITAMBAHKAN: membaca kolom foods dengan aman (array, JSON, atau JSON yang ter-encode dua kali)
    private function bacaFoods($foods): array
    {
        if (is_string($foods)) {
            $foods = json_decode($foods, true);
            if (is_string($foods)) {
                $foods = json_decode($foods, true);
            }
        }
        return is_array($foods) ? $foods : [];
    }

    // ✅ DIPERBAIKI: pencarian poster memakai katalog + cadangan nama judul, dan fallback ke gambar lokal
    // (sebelumnya memakai via.placeholder.com yang butuh internet dan sering gagal dimuat)
    private function cariPoster(string $kunci, string $judul): string
    {
        $kandidat = [];

        if (isset($this->katalog[$kunci])) {
            $kandidat[] = $this->katalog[$kunci][1];
        }

        $bersih = trim(str_replace(':', '', $judul));
        foreach (['jpg', 'png', 'jpeg'] as $ext) {
            $kandidat[] = $bersih . '.' . $ext;
            $kandidat[] = $judul . '.' . $ext;
        }

        foreach ($kandidat as $nama) {
            if (file_exists(public_path('images/' . $nama))) {
                return asset('images/' . rawurlencode($nama)); // spasi di nama file di-encode agar URL valid
            }
        }

        return asset('images/Jumbo.jpg');
    }

    public function index()
    {
        // ✅ DIPERBAIKI: status "paid" (checkout sekarang) ikut dihitung. Sebelumnya hanya success/lunas, jadi tabel selalu kosong.
        $transaksi = Transaction::where(function ($q) {
                $q->whereIn('status', ['paid', 'success', 'lunas'])
                  ->orWhereNull('status');
            })
            ->get();

        $stat = [];

        foreach ($transaksi as $trx) {
            $judulAsli = trim((string) $trx->movie_title);
            if ($judulAsli === '') continue;

            $kunci = $this->kunci($judulAsli);

            // ✅ DIPERBAIKI: jumlah tiket = jumlah kursi (sebelumnya COUNT(id) = jumlah transaksi, 1 transaksi 3 kursi dihitung 1 tiket)
            $jumlahKursi = count(array_filter(array_map('trim', explode(',', (string) $trx->seats)))) ?: 1;

            // ✅ DIPERBAIKI: pendapatan film = harga tiket saja (tanpa pajak 10% dan tanpa makanan).
            // Sebelumnya SUM(total_price) sehingga makanan dan pajak ikut dihitung sebagai pendapatan film.
            // Jika ingin memakai total bayar utuh, ganti $pendapatanTiket di bawah dengan (int) $trx->total_price.
            $totalMakanan = 0;
            foreach ($this->bacaFoods($trx->foods) as $f) {
                $totalMakanan += (int) ($f['total'] ?? ((int) ($f['qty'] ?? 0) * (int) ($f['price'] ?? 0)));
            }
            $pendapatanTiket = max(0, (int) round($trx->total_price / 1.1 - $totalMakanan));

            if (!isset($stat[$kunci])) {
                $stat[$kunci] = [
                    'kunci'   => $kunci,
                    'judul'   => $this->katalog[$kunci][0] ?? $judulAsli,
                    'qty'     => 0,
                    'revenue' => 0,
                ];
            }

            $stat[$kunci]['qty']     += $jumlahKursi;
            $stat[$kunci]['revenue'] += $pendapatanTiket;
        }

        // Urutkan berdasarkan tiket terjual (jika sama, urut berdasarkan pendapatan), lalu ambil 5 teratas
        usort($stat, function ($a, $b) {
            return [$b['qty'], $b['revenue']] <=> [$a['qty'], $a['revenue']];
        });
        $top = array_slice($stat, 0, 5);

        $dataFilm = []; 
        
        foreach ($top as $index => $film) {

            $posterUrl = $this->cariPoster($film['kunci'], $film['judul']);

            // ✅ DIPERBAIKI: sinopsis dan rating memakai data asli film dari katalog (sebelumnya kalimat umum dan rating palsu 4.9, 4.8, ...)
            $sinopsis = $this->katalog[$film['kunci']][3]
                ?? 'Saksikan keseruan aksi memukau dan pengalaman sinematik tak terlupakan dalam film "' . $film['judul'] . '" yang berhasil menduduki peringkat atas penjualan tiket terbanyak di Go-TIX.';
            $rating = $this->katalog[$film['kunci']][2] ?? '4.5';

            $dataFilm[] = [
                'rank' => '#' . ($index + 1), 
                'title' => $film['judul'],
                'qty' => number_format($film['qty'], 0, ',', '.'), 
                'revenue' => 'Rp ' . number_format($film['revenue'], 0, ',', '.'),
                'admin' => 'Sistem Go-TIX', 
                
                'poster' => $posterUrl,
                'synopsis' => $sinopsis,
                'rating' => $rating
            ];
        }

        return view('admin.filmterfavorite', compact('dataFilm'));
    }
}