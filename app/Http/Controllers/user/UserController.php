<?php

namespace App\Http\Controllers\user;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Profile; // // Import Model Profile agar bisa menyimpan data ke tabel profiles
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Menampilkan form untuk mengisi data diri pertama kali.
     */
    public function create()
    {
        return view('user.profile');
    }

    /**
     * Menyimpan atau memperbarui data profil ke database.
     */
    public function store(Request $request)
    {
        // // 1. VALIDASI INPUT
        // // Menggunakan nullable pada field tertentu agar tidak error saat diedit via modal beranda
        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'domisili'      => 'required|string|max:100',
            'no_telepon'    => 'nullable|string|max:20', // // Nullable karena di modal tidak ada input ini
            'jenis_kelamin' => 'nullable|string',
            'tgl_lahir'     => 'nullable|date',
            'bio'           => 'nullable|string', // // Input bio dari modal edit
            'foto_profil'   => 'nullable|image|mimes:jpg,png,jpeg|max:2048', // // Nama input dari setup awal
            'foto'          => 'nullable|image|mimes:jpg,png,jpeg|max:2048'  // // Nama input dari modal edit
        ]);

        // // 2. LOGIKA UPLOAD FOTO
        $path = null;
        // // Cek apakah upload dari form setup ('foto_profil') atau dari modal edit ('foto')
        if ($request->hasFile('foto_profil')) {
            $path = $request->file('foto_profil')->store('profiles', 'public');
        } elseif ($request->hasFile('foto')) {
            $path = $request->file('foto')->store('profiles', 'public');
        }

        // // 3. SIAPKAN DATA UNTUK DISIMPAN
        $dataToSave = [
            'nama_lengkap'  => $request->nama_lengkap,
            'domisili'      => $request->domisili,
        ];

        // // Hanya masukkan data ini ke array jika inputannya diisi
        // // Ini mencegah data lama hilang (tertimpa null) saat kita ngedit dari modal
        if ($request->filled('no_telepon')) $dataToSave['no_telepon'] = $request->no_telepon;
        if ($request->filled('jenis_kelamin')) $dataToSave['jenis_kelamin'] = $request->jenis_kelamin;
        if ($request->filled('tgl_lahir')) $dataToSave['tgl_lahir'] = $request->tgl_lahir;
        if ($request->filled('bio')) $dataToSave['bio'] = $request->bio;
        if ($path) $dataToSave['foto_profil'] = $path;

        // // 4. UPDATE ATAU CREATE DATA
        // // Fitur sakti Laravel: Jika user_id sudah ada di DB, data diupdate. Jika belum, dibikinkan baru.
        Profile::updateOrCreate(
            ['user_id' => Auth::id()], // // Kunci pencariannya
            $dataToSave                // // Data yang dimasukkan
        );

        // // 5. REDIRECT & NOTIFIKASI
        // // Menggunakan redirect()->route('berandauser') agar aman untuk 2 kondisi:
        // // - Pas baru pertama kali setup, otomatis dilempar ke beranda.
        // // - Pas ngedit dari modal, halamannya cuma akan nge-refresh beranda (karena tujuannya sama).
        return redirect()->route('berandauser')->with('success', 'Beranda Go-TIX lo udah siap, Bro!');
    }
}