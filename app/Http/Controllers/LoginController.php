<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Tampilkan form login
    public function index()
    {
        return view('login');
    }

    // Proses login
    public function cek_login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $role = Auth::user()->role;

            if ($role == 'admin') {
                return redirect()->intended('/admin/dashboard');
            } elseif ($role == 'guru') {
                return redirect()->intended('/guru/dashboard');
            } elseif ($role == 'siswa') {
                return redirect()->intended('/siswa/dashboard');
            } else {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Role tidak terdaftar.',
                ]);
            }
        }

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ]);
    }

    // Proses logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
