<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CekGantiPassword
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check() && Auth::user()->harus_ganti_password) {
            
            // Tentukan route ganti password berdasarkan peran (role)
            $routeGantiPassword = match (Auth::user()->peran) {
                'pembina' => 'pembina.password.force',
                'siswa'   => 'student.password.force',
                default   => null, 
            };

            // Tentukan route update password berdasarkan peran
            $routeUpdatePassword = match (Auth::user()->peran) {
                'pembina' => 'pembina.password.update',
                'siswa'   => 'student.password.update',
                default   => null,
            };

            // Jika user adalah pembina atau siswa, dan dia mencoba akses halaman lain (selain ganti password/logout)
            if ($routeGantiPassword && !$request->routeIs($routeGantiPassword) && !$request->routeIs($routeUpdatePassword) && !$request->routeIs('logout')) {
                return redirect()->route($routeGantiPassword);
            }
        }

        return $next($request);
    }
}