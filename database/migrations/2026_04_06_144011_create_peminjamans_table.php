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
        Schema::create('peminjamans', function (Blueprint $table) {
            $table->id();
            // Menghubungkan ke tabel users (siapa yang pinjam)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            
            // Menghubungkan ke tabel bukus (buku apa yang dipinjam)
            $table->foreignId('buku_id')->constrained()->onDelete('cascade');
            
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali'); // Batas waktu pengembalian
            $table->date('tanggal_dikembalikan')->nullable(); // Realisasi kembali (isi jika sudah balik)
            
            // Status peminjaman (Dipinjam, Dikembalikan, Terlambat)
            $table->enum('status', ['dipinjam', 'dikembalikan', 'terlambat'])->default('dipinjam');
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};