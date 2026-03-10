<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KomentarFoto extends Model
{
    use HasFactory;

    // Menentukan nama tabel sesuai SQL dump
    protected $table = 'komentarfotos';

    // Menentukan Primary Key
    protected $primaryKey = 'komentarID';

    /**
     * Atribut yang dapat diisi (Mass Assignable).
     */
    protected $fillable = [
        'fotoID',           // ID foto yang dikomentari
        'userID',           // ID user yang memberi komentar
        'isiKomentar',      // Konten komentar
        'tanggalKomentar',  // Tanggal saat komentar dibuat
    ];

    /**
     * Casting tipe data kolom.
     */
    protected $casts = [
        'tanggalKomentar' => 'date',
    ];

    ### Relasi Database

    /**
     * Relasi ke tabel Foto.
     * Komentar ini dimiliki oleh satu foto tertentu.
     */
    public function foto()
    {
        return $this->belongsTo(Foto::class, 'fotoID', 'fotoID');
    }

    /**
     * Relasi ke tabel User.
     * Komentar ini ditulis oleh satu user tertentu.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'userID', 'userID');
    }
}
