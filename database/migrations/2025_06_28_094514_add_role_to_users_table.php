<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     * Metode ini akan menambahkan kolom 'role' ke tabel 'users'.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menambahkan kolom 'role' dengan tipe ENUM.
            // Nilai yang diizinkan adalah 'admin' dan 'client'.
            // Nilai default untuk kolom ini adalah 'client'.
            // Kolom ini akan ditempatkan setelah kolom 'password'.
            $table->enum('role', ['admin', 'client'])->default('client')->after('password');
        });
    }

    /**
     * Balikkan migrasi.
     * Metode ini akan menghapus kolom 'role' dari tabel 'users' jika migrasi di-rollback.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Menghapus kolom 'role' dari tabel 'users'.
            $table->dropColumn('role');
        });
    }
};

