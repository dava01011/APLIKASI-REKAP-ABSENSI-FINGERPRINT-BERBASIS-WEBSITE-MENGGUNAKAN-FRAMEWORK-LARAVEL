<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        return view('login');
    }

public function cek_login(Request $request)
{
    $credentials = $request->validate([
        'email' => ['required', 'email'],
        'password' => ['required'],
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        $user = Auth::user();
        $role = $user->role;

        // LOG JIKA LOGIN BERHASIL
        activity('auth')
            ->causedBy($user)
            ->withProperties([
                'action' => 'login',
                'role' => $role,
                'ip' => $request->ip(),
            ])
            ->log("Login berhasil: {$user->nama} ({$role})");

        if ($role == 'admin') {
            return redirect()->intended('/admin/dashboard');
        } elseif ($role == 'guru') {
            return redirect()->intended('/admin/dashboard');
        } else {
            Auth::logout();
            return back()->withErrors(['email' => 'Role tidak terdaftar.']);
        }
    }

    // LOGIN GAGAL – LOG TANPA `$user`
    activity('auth')
        ->withProperties([
            'action' => 'failed_login',
            'email' => $request->email,
            'ip' => $request->ip(),
        ])
        ->log('Percobaan login gagal.');

    return back()->withErrors([
        'email' => 'Email atau password salah.',
    ]);
}


public function logout(Request $request)
{
    // Pastikan ambil data user sebelum logout
    $user = Auth::user();

    // Jika user masih login
    if ($user) {
        activity('auth')
            ->causedBy($user)
            ->withProperties([
                'action' => 'logout',
                'ip' => $request->ip(),
            ])
            ->log("Logout: {$user->nama}");
    } else {
        // Jika user sudah tidak login (session expired)
        activity('auth')
            ->withProperties([
                'action' => 'logout_expired',
                'ip' => $request->ip(),
            ])
            ->log("Logout tanpa sesi aktif (session expired)");
    }

    // Lakukan proses logout standar Laravel
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();

    // Arahkan kembali ke halaman login
    return redirect('/login')->with('success', 'Anda telah keluar dari sistem.');
}
}
