<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class GrafikBookingController extends Controller
{
    public function index()
    {
        // 1. Ambil data tren mingguan (Senin - Minggu di minggu ini)
        $weeklyValues = [];
        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::now()->startOfWeek()->addDays($i)->format('Y-m-d');
            $weeklyValues[] = Transaction::whereDate('created_at', $date)->count();
        }

        // 2. Ambil data untuk Grafik Doughnut (Berdasarkan Film/Genre)
        // Catatan: Jika Anda memiliki kolom 'genre' di tabel transactions, ganti 'movie_title' menjadi 'genre'
        $genreData = Transaction::select('movie_title as label', DB::raw('COUNT(*) as total'))
            ->groupBy('movie_title')
            ->orderBy('total', 'desc')
            ->take(5) // Ambil 5 teratas agar grafik tidak terlalu padat
            ->get();
            
        $genreLabels = $genreData->pluck('label')->toArray();
        $genreValues = $genreData->pluck('total')->toArray();

        // 3. Ambil data untuk Grafik Bar (Berdasarkan Jam Tayang / Schedule Time)
        $hourData = Transaction::select('schedule_time', DB::raw('COUNT(*) as total'))
            ->groupBy('schedule_time')
            ->orderBy('schedule_time', 'asc')
            ->get();

        $hourLabels = $hourData->pluck('schedule_time')->toArray();
        $hourValues = $hourData->pluck('total')->toArray();

        // 4. Kumpulkan semua data untuk dikirim ke View
        $data = [
            // --- Data Ringkasan (Existing) ---
            'tiket_terjual_hari_ini' => Transaction::whereDate('created_at', Carbon::today())->count(),
            
            'tiket_terjual_minggu_ini' => Transaction::whereBetween('created_at', [
                Carbon::now()->startOfWeek(), 
                Carbon::now()->endOfWeek()
            ])->count(),
            
            'film_paling_diminati' => Transaction::select('movie_title')
                ->groupBy('movie_title')
                ->orderByRaw('COUNT(*) DESC')
                ->value('movie_title') ?? '-',
                
            'jam_sibuk' => Transaction::select('schedule_time')
                ->groupBy('schedule_time')
                ->orderByRaw('COUNT(*) DESC')
                ->value('schedule_time') ?? '-',

            // --- Data Khusus Grafik (Baru) ---
            'chart_weekly' => $weeklyValues,
            'chart_genre_labels' => count($genreLabels) > 0 ? $genreLabels : ['Belum ada data'],
            'chart_genre_values' => count($genreValues) > 0 ? $genreValues : [1],
            'chart_hour_labels' => count($hourLabels) > 0 ? $hourLabels : ['Belum ada data'],
            'chart_hour_values' => count($hourValues) > 0 ? $hourValues : [0],
        ];

        return view('admin.grafikbookingadmin', compact('data'));
    }
}