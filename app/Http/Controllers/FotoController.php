<?php

namespace App\Http\Controllers;

use App\Models\Foto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use App\Models\KomentarFoto;

class FotoController extends Controller
{
    /**
     * Menampilkan form tambah foto (Khusus Admin).
     */
    public function create()
    {
        return view('foto.create');
    }

    /**
     * Menyimpan foto baru ke database[cite: 9].
     */
    public function store(Request $request)
    {
        $request->validate([
            'judulFoto' => 'required|string|max:255',
            'deskripsiFoto' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Upload file ke storage
        $path = $request->file('image')->store('produk', 'public');

        Foto::create([
            'judulFoto' => $request->judulFoto,
            'deskripsiFoto' => $request->deskripsiFoto,
            'tanggalUnggah' => now(),
            'lokasiFile' => $path,
            'userID' => Auth::id(), // Mengambil ID user yang sedang login
        ]);

        return redirect()->route('dashboard')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Menampilkan form edit (Khusus Admin).
     */
    public function edit($id)
    {
        $foto = Foto::findOrFail($id);
        return view('foto.edit', compact('foto'));
    }

    /**
     * Memperbarui data foto.
     */
    public function update(Request $request, $id)
    {
        $foto = Foto::findOrFail($id);
        
        $request->validate([
            'judulFoto' => 'required',
            'deskripsiFoto' => 'required',
        ]);

        if ($request->hasFile('image')) {
            // Hapus foto lama jika ada upload baru
            Storage::disk('public')->delete($foto->lokasiFile);
            $foto->lokasiFile = $request->file('image')->store('produk', 'public');
        }

        $foto->update([
            'judulFoto' => $request->judulFoto,
            'deskripsiFoto' => $request->deskripsiFoto,
        ]);

        return redirect()->route('dashboard')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * Menghapus foto dari sistem.
     */
    public function destroy($id)
    {
        $foto = Foto::findOrFail($id);
        
        // Hapus file fisik dan data di database
        Storage::disk('public')->delete($foto->lokasiFile);
        $foto->delete();

        return redirect()->route('dashboard')->with('success', 'Produk berhasil dihapus!');
    }

    public function show($id)
    {
        // Mengambil data foto berdasarkan ID beserta komentarnya
        // Menggunakan 'with' (eager loading) agar performa cepat
        $foto = Foto::with(['komentarfoto.user', 'user'])->findOrFail($id);
        
        // Mengarahkan ke file resources/views/foto/detail.blade.php
        return view('foto.detail', compact('foto'));
    }
}
