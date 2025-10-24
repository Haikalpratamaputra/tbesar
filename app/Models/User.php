<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail; // Ini opsional jika tidak menggunakan fitur verifikasi email
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Pemesanan; // Impor model Pemesanan untuk relasi

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Atribut yang dapat diisi secara massal (mass assignable).
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // **PENTING: Tambahkan kolom 'role' di sini**
    ];

    /**
     * Atribut yang seharusnya disembunyikan untuk serialisasi (misalnya saat diubah menjadi JSON).
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Atribut yang harus di-cast ke tipe data asli.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed', // Ini akan otomatis meng-hash password saat disimpan jika menggunakan Eloquent create/update
    ];

    /**
     * Definisi relasi: Satu Pengguna bisa memiliki banyak Pemesanan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function pemesanan()
    {
        // Menggunakan nama tabel 'pemesanan' sebagai foreign key di tabel Pemesanan
        return $this->hasMany(Pemesanan::class, 'user_id');
    }

    /**
     * Memeriksa apakah pengguna memiliki peran tertentu.
     *
     * @param string $role
     * @return bool
     */
    public function hasRole(string $role): bool
    {
        return $this->role === $role;
    }
}
