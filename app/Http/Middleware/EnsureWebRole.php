<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureWebRole
{
    /**
     * Memastikan pengguna sudah login via session web, memiliki peran yang diizinkan,
     * dan menetapkan scope isolasi putra/putri/child di sisi server.
     */
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login')->with('error', 'Silakan masuk terlebih dahulu.');
        }

        if (! empty($allowedRoles) && ! in_array($user->role, $allowedRoles, true)) {
            abort(403, 'Akses ditolak: peran Anda tidak memiliki izin membuka halaman ini.');
        }

        $request->attributes->set('gender_scope', $user->gender_scope);

        return $next($request);
    }
}
