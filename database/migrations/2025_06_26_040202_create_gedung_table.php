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
        Schema::create('gedung', function (Blueprint $table) {
            $table->id();
            $table->string('nama_gedung'); // Nama gedung serbaguna
            $table->text('deskripsi')->nullable(); // Deskripsi lengkap tentang gedung, bisa kosong
            $table->string('alamat'); // Alamat lokasi gedung
            $table->integer('kapasitas'); // Kapasitas maksimal orang/pengunjung gedung
            $table->decimal('harga_per_hari', 15, 2); // Harga sewa per hari gedung dengan 2 angka di belakang koma
            $table->string('gambar_utama')->nullable(); // Jalur (path) ke gambar utama gedung, bisa kosong
            // Status ketersediaan gedung: 'tersedia', 'tidak_tersedia', 'dalam_perbaikan', dll.
            $table->enum('status_ketersediaan', ['tersedia', 'tidak_tersedia', 'dalam_perbaikan'])->default('tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gedung');
    }
};
