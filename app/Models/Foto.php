<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Foto extends Model
{
    use HasFactory;

    // Menentukan nama tabel sesuai SQL dump
    protected $table = 'fotos';

    // Menentukan Primary Key yang digunakan
    protected $primaryKey = 'fotoID';

    /**
     * Atribut yang dapat diisi (Mass Assignable) sesuai kebutuhan katalog[cite: 4, 7].
     */
    protected $fillable = [
        'judulFoto',      // Judul produk
        'deskripsiFoto',  // Detail produk
        'tanggalUnggah',  // Waktu publikasi
        'lokasiFile',     // Path/nama file gambar
        'userID',         // ID Admin/User yang mengunggah
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'tanggalUnggah' => 'date',
    ];

    ### Relasi Database

    /**
     * Relasi Many-to-One ke User.
     * Mengambil data pemilik/pengunggah foto ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }

    /**
     * Relasi One-to-Many ke Komentar.
     * Mengambil semua komentar yang ada pada foto produk ini.
     */
    public function komentarfoto()
{
    // Foto memiliki banyak komentar
    return $this->hasMany(KomentarFoto::class, 'fotoID', 'fotoID');
}
}
