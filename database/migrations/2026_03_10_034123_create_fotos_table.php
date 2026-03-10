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
        Schema::create('fotos', function (Blueprint $table) {
        $table->id('fotoID');
        $table->string('judulFoto');
        $table->text('deskripsiFoto');
        $table->date('tanggalUnggah');
        $table->string('lokasiFile'); // Path file gambar
        $table->foreignId('userID')->constrained('users', 'userID')->onDelete('cascade'); // Relasi ke pengunggah
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};
