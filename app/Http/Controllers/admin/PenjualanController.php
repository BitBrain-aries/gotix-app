<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;

class PenjualanController extends Controller
{
    public function index()
    {
        // Perbaikan: Menggunakan whereIn agar sama dengan AdminController
        $hariIni = Transaction::query()
            ->whereDate('created_at', Carbon::today())
            ->whereIn('status', ['success', 'lunas'])
            ->sum('total_price');
            
        $bulanIni = Transaction::query()
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereIn('status', ['success', 'lunas'])
            ->sum('total_price');
        
        $data = [
            'total_pendapatan_hari_ini' => 'Rp ' . number_format($hariIni, 0, ',', '.'),
            'total_pendapatan_bulan_ini' => 'Rp ' . number_format($bulanIni, 0, ',', '.'),
            
            // Menghitung total kombinasi sukses & lunas
            'transaksi_sukses' => Transaction::query()->whereIn('status', ['success', 'lunas'])->count(),
            'transaksi_pending' => Transaction::query()->where('status', 'pending')->count()
        ];

        // PERBAIKAN: Menambahkan with('user') untuk memuat data relasi nama pelanggan
        $transactions = Transaction::with('user')->orderBy('created_at', 'desc')->get();

        return view('admin.penjualanadmin', compact('data', 'transactions'));
    }
}