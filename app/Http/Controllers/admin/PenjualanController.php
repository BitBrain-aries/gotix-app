<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Carbon\Carbon;

class PenjualanController extends Controller
{
    // ✅ DITAMBAHKAN: daftar status yang dihitung sebagai transaksi lunas.
    // "paid" adalah status yang disimpan checkout sekarang (sebelumnya tidak dikenali, jadi semua kartu 0).
    private array $statusLunas = ['paid', 'success', 'lunas'];

    // ✅ DITAMBAHKAN: query dasar transaksi lunas (termasuk transaksi lama yang status-nya kosong)
    private function transaksiLunas()
    {
        return Transaction::query()->where(function ($q) {
            $q->whereIn('status', $this->statusLunas)
              ->orWhereNull('status');
        });
    }

    public function index()
    {
        // ✅ DIPERBAIKI: memakai transaksiLunas() agar status "paid" ikut terhitung
        $hariIni = $this->transaksiLunas()
        
            ->whereDate('created_at', Carbon::today())
            ->sum('total_price');
            
        // ✅ DIPERBAIKI: ditambah filter tahun supaya bulan yang sama di tahun lain tidak ikut terhitung
        $bulanIni = $this->transaksiLunas()
            ->whereYear('created_at', Carbon::now()->year)
            ->whereMonth('created_at', Carbon::now()->month)
            ->sum('total_price');
        
        $data = [
            'total_pendapatan_hari_ini' => 'Rp ' . number_format($hariIni, 0, ',', '.'),
            'total_pendapatan_bulan_ini' => 'Rp ' . number_format($bulanIni, 0, ',', '.'),
            
            // ✅ DIPERBAIKI: menghitung status paid + success + lunas
            'transaksi_sukses' => $this->transaksiLunas()->count(),
            'transaksi_pending' => Transaction::query()->where('status', 'pending')->count()
        ];

        // PERBAIKAN: Menambahkan with('user') untuk memuat data relasi nama pelanggan
        $transactions = Transaction::with('user')->orderBy('created_at', 'desc')->get();

        return view('admin.penjualanadmin', compact('data', 'transactions'));
    }
}