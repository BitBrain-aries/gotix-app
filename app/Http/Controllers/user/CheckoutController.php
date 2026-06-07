<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    // Fungsi untuk menerima data dari tombol "PAY NOW" (via AJAX/Fetch)
    public function process(Request $request)
    {
        // Simpan data ke database
        $transaction = Transaction::create([
            'user_id' => Auth::id(), // Ambil ID user yang lagi login
            'movie_title' => $request->movie_title,
            'cinema_branch' => $request->cinema_branch,
            'schedule_day' => $request->schedule_day,
            'schedule_time' => $request->schedule_time,
            'seats' => $request->seats,
            'foods' => $request->foods, // Json string dari frontend
            'total_price' => $request->total_price,
            'payment_method' => $request->payment_method,
        ]);

        // Balas ke frontend (JavaScript) kalau sukses
        return response()->json([
            'success' => true,
            'transaction_id' => $transaction->id
        ]);
    }

    // Fungsi untuk menampilkan halaman Nota / E-Ticket
    public function receipt($id)
    {
        // Cari transaksi berdasarkan ID, sekalian ambil data user-nya
        $transaction = Transaction::with('user')->findOrFail($id);

        // Amankan nota! Jangan sampai user lain bisa lihat nota orang lain (kecuali admin)
        $adminEmails = ['amruiqbal@gmail.com', 'agungslamet@gmail.com', 'masucup@gmail.com', 'gilangyuda@gmail.com', 'saifulmubarok@gmail.com', 'brilianniko@gmail.com'];
        
        if ($transaction->user_id !== Auth::id() && !in_array(Auth::user()->email, $adminEmails)) {
            abort(403, 'Akses Ditolak! Ini bukan tiket kamu broo.');
        }

        // Ubah data JSON makanan jadi Array agar gampang dilooping di Blade
        $foods = json_decode($transaction->foods, true) ?? [];
        
        // [FIX] Arahkan ke view yang ada di dalam folder 'user'
        return view('user.receipt', compact('transaction', 'foods'));
    }
}