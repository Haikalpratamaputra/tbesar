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
        Schema::create('pemesanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            // Kunci asing yang merujuk ke 'id' di tabel 'gedung'. Jika gedung dihapus, pemesanan ini ikut dihapus.
            $table->foreignId('gedung_id')->constrained('gedung')->onDelete('cascade');
            $table->date('tanggal_pemesanan'); // Tanggal spesifik untuk penggunaan gedung
            $table->time('waktu_mulai'); // Waktu mulai penggunaan gedung
            $table->time('waktu_selesai'); // Waktu selesai penggunaan gedung
            $table->decimal('total_harga', 10, 2); // Total biaya pemesanan dengan 2 angka di belakang koma
            // Status terkini dari pemesanan: 'pending', 'dikonfirmasi', 'ditolak', 'selesai', 'dibatalkan'
            $table->enum('status', ['pending', 'dikonfirmasi', 'ditolak', 'selesai', 'dibatalkan'])->default('pending');
            $table->string('bukti_pembayaran')->nullable(); // Jalur (path) ke file bukti pembayaran yang diunggah, bisa kosong
            $table->text('catatan_klien')->nullable(); // Catatan tambahan dari klien pemesan, bisa kosong
            $table->text('catatan_admin')->nullable(); // Catatan internal dari admin, bisa kosong
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemesanan');
    }
};
