<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Kunci utama tabel pengguna
            $table->string('name'); // Nama lengkap pengguna
            $table->string('email')->unique(); // Alamat email, harus unik
            $table->timestamp('email_verified_at')->nullable(); // Waktu verifikasi email, bisa kosong
            $table->string('password'); // Kata sandi yang di-hash
            
            // Kolom 'role' ditambahkan untuk membedakan admin dan klien
            // Defaultnya 'client' agar pengguna baru secara otomatis menjadi klien
            $table->enum('role', ['admin', 'client'])->default('client');

            $table->rememberToken(); // Token untuk fitur "ingat saya"
            $table->timestamps(); // Otomatis menambahkan kolom 'created_at' dan 'updated_at'
        });
    }

    /**
     * Balikkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};

