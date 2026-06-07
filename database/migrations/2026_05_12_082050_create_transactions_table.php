<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            
            // // PERBAIKAN DIAGRAM: Sudah pakai constrained('users') dengan benar
            // // Cascade berarti kalau user dihapus, riwayat transaksinya ikut bersih
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade'); 
            
            // // Data tiket bioskop
            $table->string('movie_title');
            $table->string('cinema_branch');
            $table->string('schedule_day');
            $table->string('schedule_time');
            $table->string('seats');
            
            // // Data tambahan
            $table->json('foods')->nullable(); // // Format JSON sangat tepat untuk array snack
            $table->bigInteger('total_price'); // // Format angka besar untuk menampung Rupiah
            $table->string('payment_method');
            $table->string('status')->default('success'); // // Status untuk grafik laporan admin
            
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('transactions');
    }
};