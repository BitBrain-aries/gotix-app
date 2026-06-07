<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Kolom standar untuk autentikasi dan pendaftaran awal.
    // 'nama_lengkap' sudah terpasang untuk menjaga konsistensi database.
    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
    ];

    // Menyembunyikan data sensitif biar nggak bocor kalau model ini dipanggil sembarangan
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Relasi ke Profile (One-to-One).
     * Satu akun user hanya memiliki satu profil detail (domisili, foto, dll).
     */
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    /**
     * Relasi ke Transaction (One-to-Many).
     * Satu akun user bisa melakukan banyak transaksi tiket/makanan.
     */
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    // Casting otomatis untuk mengenkripsi/mengamankan password
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}