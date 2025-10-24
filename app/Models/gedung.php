<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Pemesanan; // Impor model Pemesanan
use App\Models\Fasilitas; // Impor model Fasilitas

class Gedung extends Model
{
    use HasFactory;

    // Nama tabel di database yang terkait dengan model ini.
    protected $table = 'gedung';

    // Atribut yang dapat diisi secara massal.
    protected $fillable = [
        'nama_gedung',
        'deskripsi',
        'alamat',
        'kapasitas',
        'harga_per_hari',
        'gambar_utama',
        'status_ketersediaan',
    ];

    /**
     * Definisi relasi: Satu Gedung bisa memiliki banyak Pemesanan.
     * Relasi One-to-Many.
     */
    public function pemesanan()
    {
        return $this->hasMany(Pemesanan::class, 'gedung_id');
    }

    /**
     * Definisi relasi: Satu Gedung bisa memiliki banyak Fasilitas.
     * Relasi Many-to-Many melalui tabel pivot 'gedung_fasilitas'.
     */
    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'gedung_fasilitas', 'gedung_id', 'fasilitas_id');
    }
}
