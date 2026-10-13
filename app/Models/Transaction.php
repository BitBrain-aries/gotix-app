<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    // Daftar kolom yang diizinkan untuk diisi secara otomatis (mass assignment)
    // Jika ada kolom baru di database, wajib ditambahkan ke sini ya Bro.
    protected $fillable = [
        'user_id',
        'movie_title',
        'cinema_branch',
        'schedule_day',
        'schedule_time',
        'seats',
        'foods',
        'total_price',
        'payment_method',
        'status'
    ];

    // Casting data: mengubah tipe data mentah dari database menjadi format siap pakai di Blade
    protected $casts = [
        'foods' => 'array',          // Otomatis mengubah string/JSON dari DB jadi Array PHP
        'total_price' => 'integer',  // Memastikan harga selalu berupa angka bulat
        'created_at' => 'datetime'   // Biar gampang diformat tanggalnya pakai Carbon
    ];

    // ✅ DITAMBAHKAN: alias agar view lama yang memakai show_time / selected_seats tetap jalan
    public function getShowTimeAttribute()
    {
        return $this->schedule_time;
    }

    public function getSelectedSeatsAttribute()
    {
        return $this->seats;
    }

    /**
     * Relasi ke User (Many-to-One / BelongsTo).
     * Mengikat transaksi ke pemiliknya (User).
     * Berkat relasi ini, Admin bisa narik data nama pembeli lewat: $trx->user->profile->nama_lengkap
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}