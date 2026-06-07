<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    // PERBAIKAN UTAMA: Menggunakan protected $fillable bawaan standar Laravel.
    // Penulisan #[Fillable] sebelumnya diblokir oleh Laravel sehingga data gagal tersimpan.
    // Kolom 'bio' juga ditambahkan karena di UserController ada input bio dari modal.
    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'no_telepon',
        'domisili',
        'jenis_kelamin',
        'tgl_lahir',
        'bio',         // Wajib ada agar bio tidak hilang saat diisi
        'foto_profil'
    ];

    /**
     * Relasi balik ke User (Inverse One-to-One).
     * Menandakan bahwa data profile ini (domisili, foto, dll) adalah milik SATU User.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}