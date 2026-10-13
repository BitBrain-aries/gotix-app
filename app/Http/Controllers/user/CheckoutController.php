<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    /**
     * Daftar email admin (disamakan dengan routes/web.php)
     */
    private array $adminEmails = [
        'amruiqbal@gmail.com',
        'agungslamet@gmail.com',
        'masucup@gmail.com',
        'gilangyuda@gmail.com',
        'saifilmubarok@gmail.com',
        'brilianniko@gmail.com',
    ];

    /**
     * Menerima data dari tombol PAY NOW (fetch JavaScript)
     */
    public function process(Request $request)
    {
        // 1. Validasi sesuai payload dari frontend
        $data = $request->validate([
            'movie_title'    => 'required|string|max:255',
            'cinema_branch'  => 'nullable|string|max:255',
            'schedule_day'   => 'nullable|string|max:100',
            'show_time'      => 'required|string|max:50',
            'selected_seats' => 'required|string',
            'foods'          => 'nullable|string',
            'total_price'    => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:100',
        ]);

        // 2. Ubah foods dari JSON string menjadi array (model sudah cast 'foods' => 'array')
        $foods = json_decode($data['foods'] ?? '[]', true);
        if (!is_array($foods)) {
            $foods = [];
        }

        // 3. Simpan ke database
        try {
            $transaction = Transaction::create([
                'user_id'        => Auth::id(),
                'movie_title'    => $data['movie_title'],
                'cinema_branch'  => $data['cinema_branch'] ?? null,
                'schedule_day'   => $data['schedule_day'] ?? null,
                'schedule_time'  => $data['show_time'],        // ✅ DIPERBAIKI: kolom asli = schedule_time
                'seats'          => $data['selected_seats'],   // ✅ DIPERBAIKI: kolom asli = seats
                'foods'          => $foods,                    // ✅ DIPERBAIKI: kirim array (jangan json_encode)
                'total_price'    => (int) round($data['total_price']),
                'payment_method' => $data['payment_method'],
                'status'         => 'paid',                    // ✅ DITAMBAHKAN: kolom status ada di model
            ]);
        } catch (\Throwable $e) {
            Log::error('Checkout gagal: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan transaksi: ' . $e->getMessage(),
            ], 500);
        }

        // 4. Response JSON untuk frontend
        return response()->json([
            'success'        => true,
            'transaction_id' => $transaction->id,
        ]);
    }

    /**
     * Menampilkan halaman Nota / E-Ticket (Receipt)
     */
    public function receipt($id)
    {
        
        $transaction = Transaction::with('user')->findOrFail($id);

        // Hanya pemilik tiket atau admin yang boleh lihat
        if ($transaction->user_id !== Auth::id() && !in_array(Auth::user()->email, $this->adminEmails)) {
            abort(403, 'Akses Ditolak! Ini bukan tiket kamu broo.');
        }

        // Karena model sudah cast foods ke array, tinggal pakai langsung
        $foods = is_array($transaction->foods)
            ? $transaction->foods
            : (json_decode($transaction->foods ?? '[]', true) ?? []);

        return view('user.receipt', compact('transaction', 'foods'));
    }
}