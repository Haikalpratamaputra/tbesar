<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User; // Impor model User
use App\Models\Gedung; // Impor model Gedung

class Pemesanan extends Model
{
    use HasFactory;

    // Nama tabel di database yang terkait dengan model ini.
    // Jika nama model singular (Pemesanan) dan nama tabel plural (pemesanan), Laravel secara otomatis mencocokkan.
    // Namun, lebih aman untuk secara eksplisit menentukannya jika ada perbedaan penamaan.
    protected $table = 'pemesanan';

    // Atribut yang dapat diisi secara massal (mass assignable).
    // Ini adalah kolom-kolom yang boleh diisi melalui request dari form.
    protected $fillable = [
        'user_id',
        'gedung_id',
        'tanggal_pemesanan',
        'waktu_mulai',
        'waktu_selesai',
        'total_harga',
        'status',
        'bukti_pembayaran',
        'catatan_klien',
        'catatan_admin',
    ];

    /**
     * Definisi relasi: Pemesanan ini dimiliki oleh satu Pengguna (User).
     * Relasi One-to-Many (Inverse) atau Belongs To.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Definisi relasi: Pemesanan ini merujuk ke satu Gedung.
     * Relasi One-to-Many (Inverse) atau Belongs To.
     */
    public function gedung()
    {
        return $this->belongsTo(Gedung::class, 'gedung_id');
    }
}
