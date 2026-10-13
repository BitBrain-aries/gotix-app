<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class MakananTerfavoriteController extends Controller
{
    // ✅ DITAMBAHKAN: nama menu => nama file gambar di public/images.
    // Penyebab foto sering tidak muncul: nama menu di keranjang tidak sama dengan nama file
    // (contoh menu "Croffle Sweet" tetapi filenya "Croffle.jpg", "Mineral Water" tetapi filenya "MIneral Water.jpg").
    private array $fileGambar = [
        'Jagung Bakar'         => 'Jagung Bakar.jpg',
        'Croffle Sweet'        => 'Croffle.jpg',
        'Chicken Wing'         => 'Chicken Wing.jpg',
        'French Fries'         => 'French fries.jpg',
        'Nachos'               => 'Nachos.jpg',
        'Coca Cola'            => 'Coca Cola.jpg',
        'Sprite'               => 'Sprite.jpg',
        'Lemon Tea'            => 'Lemon tea.jpg',
        'Mineral Water'        => 'MIneral Water.jpg',
        'Coffe Latte'          => 'Coffe Latte.jpg',
        'Chocolate Milkshake'  => 'Chocolate Milkshake.jpg',
        'Strawberry Milkshake' => 'Strawberry Milkshake.jpg',
        'Vanilla Oreo'         => 'Vanilla Oreo.jpg',
        'Brownis'              => 'Brownis.jpg',
        'Cookies'              => 'Cookies.jpg',
        'Donut Chocolate'      => 'Donut Chocolate.jpg',
        'Waffle Ice Cream'     => 'Waffle Ice Cream.jpg',
    ];

    // ✅ DITAMBAHKAN: deskripsi asli tiap menu (sama dengan yang tampil di halaman user)
    private array $deskripsiMenu = [
        'Jagung Bakar'         => 'Jagung Bakar rasa asin gurih klasik bioskop yang legendaris.',
        'Croffle Sweet'        => 'Croffle renyah manis lumer di mulut. Pilihan terbaik hari ini!',
        'Chicken Wing'         => 'Sayap ayam panggang bumbu BBQ manis gurih nikmat.',
        'French Fries'         => 'Kentang goreng renyah disiram saus gurih lumer.',
        'Nachos'               => 'Keripik jagung renyah dengan saus keju spesial.',
        'Coca Cola'            => 'Kesegaran soda dingin pelepas dahaga saat nonton.',
        'Sprite'               => 'Sensasi lemon lime yang menyegarkan tenggorokan.',
        'Lemon Tea'            => 'Perpaduan teh pilihan dengan segarnya lemon asli.',
        'Mineral Water'        => 'Air mineral murni segarkan tubuh dan fokus.',
        'Coffe Latte'          => 'Kopi espresso dengan paduan susu lembut hangat.',
        'Chocolate Milkshake'  => 'Susu kocok cokelat kental manis penambah mood.',
        'Strawberry Milkshake' => 'Susu kocok stroberi segar nan manis.',
        'Vanilla Oreo'         => 'Paduan vanilla dan biskuit oreo lumer di mulut.',
        'Brownis'              => 'Brownis cokelat pekat panggang super legit.',
        'Cookies'              => 'Kue kering choco chip renyah untuk ngemil santai.',
        'Donut Chocolate'      => 'Donat empuk dilapisi saus cokelat lumer tebal.',
        'Waffle Ice Cream'     => 'Waffle hangat dengan topping es krim manis dingin.',
    ];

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

    public function index()
    {
        // 1. Ambil semua transaksi yang punya data makanan dan sudah lunas
        // ✅ DIPERBAIKI: status "paid" (checkout sekarang) ikut dihitung. Sebelumnya hanya success/lunas, jadi tabel selalu kosong.
        $transactions = Transaction::whereNotNull('foods')
            ->where(function ($q) {
                $q->whereIn('status', ['paid', 'success', 'lunas'])
                  ->orWhereNull('status');
            })
            ->get();
        
        $foodStats = []; 

        // 2. Bongkar data JSON
        foreach ($transactions as $trx) {
            foreach ($this->bacaFoods($trx->foods) as $food) {
                $name = trim($food['name'] ?? '');
                if ($name === '') continue; // ✅ DIPERBAIKI: item tanpa nama dilewati (dulu jadi "Unknown")

                $qty = (int) ($food['qty'] ?? 1);
                // ✅ DIPERBAIKI: jika "total" tidak ada, hitung dari harga x jumlah
                $total = (int) ($food['total'] ?? ((int) ($food['price'] ?? 0) * $qty));

                if (!isset($foodStats[$name])) {
                    $foodStats[$name] = ['name' => $name, 'qty' => 0, 'revenue' => 0];
                }
                
                $foodStats[$name]['qty'] += $qty;
                $foodStats[$name]['revenue'] += $total;
            }
        }

        // 3. Urutkan berdasarkan quantity (jika sama, urut berdasarkan pendapatan)
        usort($foodStats, function($a, $b) {
            return [$b['qty'], $b['revenue']] <=> [$a['qty'], $a['revenue']];
        });

        // 4. Ambil 5 teratas
        $topFoods = array_slice($foodStats, 0, 5);
        
        $dataMakanan = []; 
        
        // 5. Susun data untuk dikirim ke view
        foreach ($topFoods as $index => $food) {
            
            // ✅ DIPERBAIKI: nama file gambar diambil dari daftar di atas, spasi di-encode agar URL valid
            $namaFile = $this->fileGambar[$food['name']] ?? ($food['name'] . '.jpg');
            $posterUrl = asset('images/' . rawurlencode($namaFile));
            
            // ✅ DIPERBAIKI: memakai deskripsi asli menu, bukan kalimat umum
            $deskripsi = $this->deskripsiMenu[$food['name']]
                ?? 'Nikmati kesegaran dan kelezatan "' . $food['name'] . '" yang menjadi menu F&B pilihan paling favorit pelanggan setia Go-TIX.';
            $rating = '4.' . (9 - $index); 

            $dataMakanan[] = [
                'rank' => '#' . ($index + 1),
                'name' => $food['name'],
                'qty' => number_format($food['qty'], 0, ',', '.'),
                'revenue' => 'Rp ' . number_format($food['revenue'], 0, ',', '.'),
                'admin' => 'Sistem Go-TIX',
                'poster' => $posterUrl,
                'synopsis' => $deskripsi,
                'rating' => $rating
            ];
        }

        return view('admin.makananterfavorite', compact('dataMakanan'));
    }
}