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
    /**
     * ✅ DITAMBAHKAN: query dasar transaksi yang dihitung sebagai pendapatan.
     * Menerima status 'paid' (checkout sekarang), 'success', 'lunas', dan transaksi lama yang status-nya kosong.
     */
    private function transaksiSah()
    {
        return Transaction::where(function ($q) {
            $q->whereIn('status', ['paid', 'success', 'lunas'])
              ->orWhereNull('status');
        });
    }

    public function index()
    {
        // ✅ DIPERBAIKI: kursi favorit dihitung per kursi (dulu per kombinasi "B3, B4" sebagai satu)
        $seatCounts = [];
        foreach (Transaction::pluck('seats') as $seatString) {
            foreach (array_filter(array_map('trim', explode(',', (string) $seatString))) as $seat) {
                $seatCounts[$seat] = ($seatCounts[$seat] ?? 0) + 1;
            }
        }
        arsort($seatCounts);

        // 1. DATA WIDGET ATAS (STATISTIK CEPAT)
        $data = [
            'film_terbanyak' => Transaction::select('movie_title')->groupBy('movie_title')->orderByRaw('COUNT(*) DESC')->value('movie_title') ?? 'Belum Ada Data',
            'kursi_favorit' => array_key_first($seatCounts) ?? '-',
            'jam_favorit' => Transaction::select('schedule_time')->groupBy('schedule_time')->orderByRaw('COUNT(*) DESC')->value('schedule_time') ?? '00:00',
            // ✅ DIPERBAIKI: tambah filter tahun supaya bulan yang sama di tahun lain tidak ikut terhitung
            'user_baru_bulan_ini' => User::whereYear('created_at', Carbon::now()->year)->whereMonth('created_at', Carbon::now()->month)->count(),
        ];

        // 2. CHART SALES (LINE)
        $dataPendapatan = [];
        for ($m = 1; $m <= 12; $m++) {
            // ✅ DIPERBAIKI: memakai transaksiSah() (sebelumnya hanya status success/lunas, jadi selalu 0)
            $dataPendapatan[] = (int) $this->transaksiSah()->whereYear('created_at', date('Y'))->whereMonth('created_at', $m)->sum('total_price');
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
        // ✅ DIPERBAIKI: memakai transaksiSah()
        $semuaTransaksi = $this->transaksiSah()->get();

        foreach ($semuaTransaksi as $trx) {
            // Decode JSON makanan (aman untuk string maupun array)
            $foods = is_string($trx->foods) ? json_decode($trx->foods, true) : $trx->foods;
            $foods = is_array($foods) ? $foods : [];

            $totalMakanan = 0;
            foreach ($foods as $f) {
                $totalMakanan += (int) ($f['total'] ?? ((int) ($f['qty'] ?? 0) * (int) ($f['price'] ?? 0)));
            }

            // A. TIKET FILM
            $movie = $trx->movie_title;
            $jumlahKursi = count(array_filter(array_map('trim', explode(',', (string) $trx->seats)))) ?: 1;

            // ✅ DIPERBAIKI: pendapatan tiket = total bayar tanpa pajak 10% dan tanpa makanan
            // (sebelumnya total_price utuh, jadi makanan dan pajak ikut terhitung sebagai pendapatan tiket)
            $subtotal = $trx->total_price / 1.1;
            $pendapatanTiket = max(0, round($subtotal - $totalMakanan));

            if (!isset($productSales[$movie])) {
                $productSales[$movie] = ['name' => $movie, 'cat' => 'Tickets', 'price' => 35000, 'qty' => 0, 'rev' => 0];
            }
            $productSales[$movie]['qty'] += $jumlahKursi; // ✅ DIPERBAIKI: jumlah tiket = jumlah kursi (dulu selalu +1)
            $productSales[$movie]['rev'] += $pendapatanTiket;

            // B. MAKANAN
            foreach ($foods as $f) {
                $name = $f['name'] ?? null;
                if (!$name) continue; // ✅ DIPERBAIKI: lewati item tanpa nama agar tidak error
                $qty = (int) ($f['qty'] ?? 0);
                $price = (int) ($f['price'] ?? 0);
                
                if (!isset($foodCounts[$name])) $foodCounts[$name] = 0;
                $foodCounts[$name] += $qty;
                
                if (!isset($productSales[$name])) {
                    $productSales[$name] = ['name' => $name, 'cat' => 'F&B', 'price' => $price, 'qty' => 0, 'rev' => 0];
                }
                $productSales[$name]['qty'] += $qty;
                $productSales[$name]['rev'] += ($qty * $price);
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