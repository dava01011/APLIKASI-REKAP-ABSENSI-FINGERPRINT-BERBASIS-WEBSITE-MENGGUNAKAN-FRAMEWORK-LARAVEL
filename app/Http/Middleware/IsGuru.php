<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsGuru
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            // HANYA izinkan guru
            if ($role === 'guru') {
                return $next($request);
            }

            // Jika admin mencoba akses guru, redirect ke dashboard admin
            if ($role === 'admin') {
                return redirect('/admin/dashboard')->withErrors(['email' => 'Anda tidak memiliki akses ke halaman guru.']);
            }
        }

        return redirect('/login')->withErrors(['email' => 'Anda tidak memiliki akses ke halaman ini.']);
    }
}
