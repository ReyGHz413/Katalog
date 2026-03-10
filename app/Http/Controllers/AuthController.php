<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menangani proses Register 
    public function register(Request $request)
    {
        $request->validate([
            'username' => 'required|unique:users',
            'password' => 'required|min:5',
            'email' => 'required|email|unique:users',
            'namaLengkap' => 'required',
            'alamat' => 'required',
        ]);

        User::create([
            'username' => $request->username,
            'password' => Hash::make($request->password), // Enkripsi password
            'email' => $request->email,
            'namaLengkap' => $request->namaLengkap,
            'alamat' => $request->alamat,
            'role' => 'user', // Default role saat daftar adalah user
        ]);

        return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
    }

    // Menangani proses Login 
    public function login(Request $request)
{
    $credentials = $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        
        // Logika Pengalihan Berdasarkan Role
        if (Auth::user()->role === 'admin') {
            return redirect()->intended('/admin/dashboard');
        }
        
        return redirect()->intended('/dashboard');
    }

    return back()->withErrors(['username' => 'Username atau password salah.']);
}

    // Menangani proses Logout 
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
    // Menampilkan halaman Login
public function showLogin()
{
    return view('auth.login'); // Memastikan mencari file di resources/views/auth/login.blade.php
}

// Menampilkan halaman Register
public function showRegister()
{
    return view('auth.register'); // Memastikan mencari file di resources/views/auth/register.blade.php
}
}
