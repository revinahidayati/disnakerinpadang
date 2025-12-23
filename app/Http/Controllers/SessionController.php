<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SessionController extends Controller
{
    // Menampilkan form login
    public function index()
    {
        return view('auth.login'); 
        // arahkan ke resources/views/auth/login.blade.php
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi form login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        // Cek login pakai Auth
        if (auth()->attempt($request->only('email', 'password'))) {
            return redirect('/'); // kalau sukses, ke halaman utama
        }

        // Kalau gagal
        return back()->withErrors([
            'email' => 'Email atau password salah!'
        ]);
    }

    // Logout
    public function logout()
    {
        auth()->logout();
        return redirect('/login');
    }
}