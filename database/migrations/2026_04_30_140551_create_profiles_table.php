<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            
            // // PERBAIKAN DIAGRAM: Dipertegas dengan constrained('users')
            // // Ini yang bikin garis relasi nyambung ke tabel users di diagram database lo
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // // Field data diri Go-TIX
            $table->string('nama_lengkap');
            $table->string('domisili'); // // Wajib diisi (sesuai validasi Controller lo)
            
            // // PERBAIKAN ERROR RECORD: Dibuat nullable() agar sinkron dengan Controller
            // // Kalau nggak di-nullable, database nolak data yang kosong dari modal UI lo
            $table->string('no_telepon')->nullable();
            $table->string('jenis_kelamin')->nullable(); 
            $table->date('tgl_lahir')->nullable();
            
            // // PERBAIKAN FATAL: Tambah kolom bio! Sebelumnya gagal record karena kolom ini ga ada
            $table->text('bio')->nullable(); 
            
            $table->string('foto_profil')->nullable();
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};