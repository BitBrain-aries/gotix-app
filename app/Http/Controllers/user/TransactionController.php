<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    private array $adminEmails = [
        'amruiqbal@gmail.com',
        'agungslamet@gmail.com',
        'masucup@gmail.com',
        'gilangyuda@gmail.com',
        'saifilmubarok@gmail.com',
        'brilianniko@gmail.com',
    ];

    /**
     * Riwayat transaksi milik user yang sedang login
     */
    public function index()
    {
        $transactions = Transaction::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('user.riwayat', compact('transactions'));
    }

    /**
     * Detail E-Ticket berdasarkan ID transaksi
     */
    public function show($id)
    {
        $transaction = Transaction::with('user')->findOrFail($id);

        if ($transaction->user_id !== Auth::id() && !in_array(Auth::user()->email, $this->adminEmails)) {
            abort(403, 'Akses Ditolak! Ini bukan tiket kamu broo.');
        }

        $foods = is_array($transaction->foods)
            ? $transaction->foods
            : (json_decode($transaction->foods ?? '[]', true) ?? []);

        return view('user.receipt', compact('transaction', 'foods'));
    }
}