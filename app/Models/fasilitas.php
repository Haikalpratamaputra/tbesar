<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Gedung; // Impor model Gedung

class fasilitas extends Model
{
    use HasFactory;
    // Nama tabel di database yang terkait dengan model ini.
    protected $table = 'fasilitas';

    // Atribut yang dapat diisi secara massal.
    protected $fillable = [
        'nama_fasilitas',
        'ikon',
    ];

    /**
     * Definisi relasi: Satu Fasilitas bisa dimiliki oleh banyak Gedung.
     * Relasi Many-to-Many melalui tabel pivot 'gedung_fasilitas'.
     */
    public function gedung()
    {
        return $this->belongsToMany(Gedung::class, 'gedung_fasilitas', 'fasilitas_id', 'gedung_id');
    }
}
