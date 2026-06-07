<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction; 
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function index()
    {
        // 1. DATA WIDGET ATAS (STATISTIK CEPAT)
        $data = [
            'film_terbanyak' => Transaction::select('movie_title')->groupBy('movie_title')->orderByRaw('COUNT(*) DESC')->value('movie_title') ?? 'Belum Ada Data',
            'kursi_favorit' => Transaction::select('seats')->groupBy('seats')->orderByRaw('COUNT(*) DESC')->value('seats') ?? '-',
            'jam_favorit' => Transaction::select('schedule_time')->groupBy('schedule_time')->orderByRaw('COUNT(*) DESC')->value('schedule_time') ?? '00:00',
            'user_baru_bulan_ini' => User::whereMonth('created_at', Carbon::now()->month)->count(),
        ];

        // 2. CHART SALES (LINE)
        $dataPendapatan = [];
        for ($m = 1; $m <= 12; $m++) {
            $dataPendapatan[] = Transaction::whereIn('status', ['success', 'lunas'])->whereYear('created_at', date('Y'))->whereMonth('created_at', $m)->sum('total_price');
        }
        $chartSales = ['labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'], 'data' => $dataPendapatan];

        // 3. CHART PAYMENTS (DONAT)
        $chartPayment = [
            'labels' => ['GoPay', 'Virtual Account', 'Debit Card'],
            'data'   => [
                Transaction::where('payment_method', 'LIKE', 'GoPay%')->count(),
                Transaction::where('payment_method', 'LIKE', 'Virtual Account%')->count(),
                Transaction::where('payment_method', 'LIKE', 'Debit%')->count(),
            ]
        ];

        // 4. CHART FOOD & PRODUCT SELL (DINAMIS)
        $foodCounts = [];
        $productSales = []; 
        $semuaTransaksi = Transaction::whereIn('status', ['success', 'lunas'])->get();

        foreach ($semuaTransaksi as $trx) {
            // A. TIKET FILM
            $movie = $trx->movie_title;
            if (!isset($productSales[$movie])) {
                $productSales[$movie] = ['name' => $movie, 'cat' => 'Tickets', 'price' => 35000, 'qty' => 0, 'rev' => 0];
            }
            $productSales[$movie]['qty'] += 1;
            $productSales[$movie]['rev'] += $trx->total_price;

            // B. MAKANAN (Decode JSON aman)
            $foods = is_string($trx->foods) ? json_decode($trx->foods, true) : $trx->foods;
            if (is_array($foods)) {
                foreach ($foods as $f) {
                    $name = $f['name'];
                    $qty = (int)$f['qty'];
                    $price = (int)$f['price'];
                    
                    if (!isset($foodCounts[$name])) $foodCounts[$name] = 0;
                    $foodCounts[$name] += $qty;
                    
                    if (!isset($productSales[$name])) {
                        $productSales[$name] = ['name' => $name, 'cat' => 'F&B', 'price' => $price, 'qty' => 0, 'rev' => 0];
                    }
                    $productSales[$name]['qty'] += $qty;
                    $productSales[$name]['rev'] += ($qty * $price);
                }
            }
        }
        
        // Finalisasi Grafik Food & Tabel
        arsort($foodCounts);
        $chartFood = ['labels' => array_keys(array_slice($foodCounts, 0, 5, true)), 'data' => array_values(array_slice($foodCounts, 0, 5, true))];
        usort($productSales, function($a, $b) { return $b['rev'] <=> $a['rev']; });
        $topProducts = array_slice($productSales, 0, 5);

        // 5. CHART LOCATION
        $locs = Transaction::select('cinema_branch', DB::raw('count(*) as total'))->groupBy('cinema_branch')->orderByDesc('total')->take(4)->get();
        $chartLocation = ['labels' => $locs->pluck('cinema_branch')->toArray() ?: ['N/A'], 'data' => $locs->pluck('total')->toArray() ?: [0]];

        $transaksiTerbaru = Transaction::with('user')->latest()->take(5)->get();

        return view('admin.dashboardadmin', compact('data', 'chartSales', 'chartPayment', 'chartFood', 'chartLocation', 'transaksiTerbaru', 'topProducts'));
    }
}