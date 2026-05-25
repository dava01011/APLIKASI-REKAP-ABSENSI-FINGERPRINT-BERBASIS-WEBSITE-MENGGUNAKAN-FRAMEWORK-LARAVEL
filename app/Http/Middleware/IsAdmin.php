<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $role = Auth::user()->role;

            // HANYA izinkan admin
            if ($role === 'admin') {
                return $next($request);
            }

            // Jika guru mencoba akses admin, redirect ke dashboard guru
            if ($role === 'guru') {
                return redirect('/guru/dashboard')->withErrors(['email' => 'Anda tidak memiliki akses ke halaman admin.']);
            }
        }

        return redirect('/login')->withErrors(['email' => 'Anda tidak memiliki akses ke halaman ini.']);
    }
}
