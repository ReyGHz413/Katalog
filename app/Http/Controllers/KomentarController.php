<?php

namespace App\Http\Controllers;

use App\Models\KomentarFoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KomentarController extends Controller
{
    public function store(Request $request, $fotoID)
    {
        // Validasi input
        $request->validate([
            'isiKomentar' => 'required|string|max:500',
        ]);

        // Simpan ke database
        KomentarFoto::create([
            'fotoID' => $fotoID,
            'userID' => Auth::id(),
            'isiKomentar' => $request->isiKomentar,
            'tanggalKomentar' => now(),
        ]);

        return back()->with('success', 'Komentar berhasil ditambahkan!');
    }

    public function destroy($id)
    {
        $komentar = KomentarFoto::findOrFail($id);

        // Keamanan: Hanya pemilik komentar atau Admin yang bisa menghapus
        if (Auth::id() === $komentar->userID || Auth::user()->role === 'admin') {
            $komentar->delete();
            return back()->with('success', 'Komentar berhasil dihapus.');
        }

        return back()->with('error', 'Anda tidak memiliki akses.');
    }
}