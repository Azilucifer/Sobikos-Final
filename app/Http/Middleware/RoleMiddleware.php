<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next, $role): Response
    {
        // 1. Cek apakah user sudah login? Kalau belum, tendang ke login.
        if (! $request->user()) {
            return redirect('/login');
        }

        // 2. Cek apakah Role user sesuai dengan yang diminta?
        // Misal: Kita minta 'owner', tapi yang datang 'tenant', maka DITOLAK.
        if ($request->user()->role !== $role) {
            // Kalau dia maksa masuk area Admin, lempar dia ke Halaman Depan
            return redirect('/'); 
        }

        // 3. Kalau aman, silakan lewat.
        return $next($request);
    }
}
