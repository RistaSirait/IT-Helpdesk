<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Menampilkan halaman login
    public function showLoginForm()
    {
        return view('auth.login'); // Pastikan file blade Anda ada di resources/views/auth/login.blade.php
    }

    // Proses login
    public function login(Request $request)
{
    // Validasi input
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    // Proses login pakai username
    if (Auth::attempt([
        'username' => $request->username,
        'password' => $request->password,
    ])) {
        $request->session()->regenerate();
        return redirect('/admin/dashboard');
    }

    // Jika login gagal
    return back()->withErrors([
        'username' => 'Username atau password salah.',
    ])->onlyInput('username');
}


    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();

        // Menghapus session agar aman
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Setelah logout, lempar kembali ke halaman welcome atau login
        return redirect('login');
    }

}