<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckRole
{
    /**
     * Middleware untuk memeriksa role user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @param  mixed ...$roles
     * @return mixed
     */
    public function handle(Request $request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            return redirect('/login')->with('Pesan', 'Silakan login terlebih dahulu.');
        }

        $userRole = strtolower($user->role ?? '');
        $roles    = array_map('strtolower', $roles);

        // Admin & Superadmin selalu akses penuh
        if (in_array($userRole, ['admin', 'superadmin'])) {
            return $next($request);
        }

        // Kalau ada role spesifik, cek apakah cocok
        if (!empty($roles)) {
            if (in_array($userRole, $roles)) {
                return $next($request);
            }
            return redirect('/dashboard')->with('Pesan', 'Maaf, Anda tidak memiliki akses ke halaman ini.');
        }

        // Default (jika tidak ada role diberikan) → izinkan
        return $next($request);
    }
}
