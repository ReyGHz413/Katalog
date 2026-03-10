<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Menentukan nama tabel (karena default Laravel adalah 'users' jamak)
    protected $table = 'users';

    // Menentukan Primary Key yang digunakan
    protected $primaryKey = 'userID';

    /**
     * Atribut yang dapat diisi secara massal (Mass Assignable).
     * Sesuai dengan kolom pada tabel 'users'.
     */
    protected $fillable = [
        'username',      //
        'password',      //
        'email',         //
        'namaLengkap',   //
        'alamat',        //
        'role',          //
    ];

    /**
     * Atribut yang harus disembunyikan saat serialisasi (seperti API).
     */
    protected $hidden = [
        'password',       //
        'remember_token', //
    ];

    /**
     * Casting tipe data untuk kolom tertentu.
     */
    protected $casts = [
        'password' => 'hashed', // Mengamankan password secara otomatis
    ];
    
    ### Relasi Database
    
    /**
     * Relasi One-to-Many ke tabel Fotos.
     * Seorang User dapat mengunggah banyak foto.
     */
    public function fotos()
    {
        return $this->hasMany(Foto::class, 'userID', 'userID');
    }

    /**
     * Relasi One-to-Many ke tabel Komentar.
     * Seorang User dapat memberikan banyak komentar.
     */
    public function komentarfoto()
{
    // Foto memiliki banyak komentar
    return $this->hasMany(KomentarFoto::class, 'fotoID', 'fotoID');
}

    /**
     * Helper untuk mengecek role Admin.
     * Berguna untuk membatasi fitur Tambah/Edit/Hapus Produk.
     */
    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}