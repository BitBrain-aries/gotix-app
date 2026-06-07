<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;

class MakananTerfavoriteController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data transaksi yang sukses
        $transactions = Transaction::whereNotNull('foods')->whereIn('status', ['success', 'lunas'])->get();
        
        $foodStats = []; 

        // 2. Bongkar data JSON
        foreach ($transactions as $trx) {
            $foods = is_array($trx->foods) ? $trx->foods : json_decode($trx->foods, true);
            
            if (is_array($foods)) {
                foreach ($foods as $food) {
                    $name = $food['name'] ?? 'Unknown';
                    $qty = $food['qty'] ?? 1;
                    $total = $food['total'] ?? 0;

                    if (!isset($foodStats[$name])) {
                        $foodStats[$name] = ['name' => $name, 'qty' => 0, 'revenue' => 0];
                    }
                    
                    $foodStats[$name]['qty'] += $qty;
                    $foodStats[$name]['revenue'] += $total;
                }
            }
        }

        // 3. Urutkan berdasarkan quantity
        usort($foodStats, function($a, $b) {
            return $b['qty'] <=> $a['qty'];
        });

        // 4. Ambil 5 teratas
        $topFoods = array_slice($foodStats, 0, 5);
        
        $dataMakanan = []; 
        
        // 5. Susun data untuk dikirim ke view
        foreach ($topFoods as $index => $food) {
            
            // ==========================================
            // LOGIKA GAMBAR DARI FOLDER PUBLIC/IMAGES
            // ==========================================
            // Langsung pakai nama asli + .jpg (Contoh: "Donut Chocolate.jpg")
            $posterUrl = asset('images/' . $food['name'] . '.jpg');
            
            $deskripsi = 'Nikmati kesegaran dan kelezatan "' . $food['name'] . '" yang menjadi menu F&B pilihan paling favorit pelanggan setia Go-TIX minggu ini.';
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