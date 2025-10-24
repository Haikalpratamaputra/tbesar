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
        Schema::create('gedung_fasilitas', function (Blueprint $table) {
            // Kunci asing ke tabel 'gedung'. Jika gedung dihapus, entri pivot ini ikut dihapus.
            $table->foreignId('gedung_id')->constrained('gedung')->onDelete('cascade');
            // Kunci asing ke tabel 'fasilitas'. Jika fasilitas dihapus, entri pivot ini ikut dihapus.
            $table->foreignId('fasilitas_id')->constrained('fasilitas')->onDelete('cascade');
            // Menjadikan kombinasi gedung_id dan fasilitas_id sebagai kunci utama (untuk mencegah duplikasi)
            $table->primary(['gedung_id', 'fasilitas_id']);
            // Kolom timestamps biasanya tidak diperlukan di tabel pivot sederhana,
            // tetapi bisa ditambahkan jika perlu melacak kapan relasi ini dibuat.
            // $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gedung_fasilitas');
    }
};
