<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureGenderScope
{
    /**
     * Memastikan pengguna memiliki peran valid dan menetapkan scope isolasi data
     * (all, putra, putri, child) pada request agar seluruh controller konsisten.
     */
    public function handle(Request $request, Closure $next, string ...$allowedRoles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json(['message' => 'Silakan masuk terlebih dahulu.'], 401);
        }

        if (! empty($allowedRoles) && ! in_array($user->role, $allowedRoles, true)) {
            return response()->json([
                'message' => 'Akses ditolak: peran Anda tidak memiliki izin untuk aksi ini.',
            ], 403);
        }

        $request->attributes->set('gender_scope', $user->gender_scope);

        return $next($request);
    }
}
