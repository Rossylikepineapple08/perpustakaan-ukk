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
        Schema::create('bukus', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('judul', 255); // Judul Buku
            $table->string('slug')->unique(); // URL friendly (misal: laskar-pelangi)
            $table->string('penulis', 150); // Nama Pengarang
            $table->string('penerbit', 150); // Nama Penerbit
            $table->year('tahun_terbit'); // Tahun Terbit
            $table->string('isbn', 20)->unique()->nullable(); // Nomor ISBN
            $table->text('deskripsi')->nullable(); // Sinopsis Singkat
            $table->integer('stok')->default(0); // Jumlah buku tersedia
            $table->string('sampul')->nullable(); // Nama file gambar sampul
            $table->timestamps(); // created_at & updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};