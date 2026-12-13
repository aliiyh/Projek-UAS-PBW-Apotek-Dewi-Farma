<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        $user = $request->user();

        if (!$user) {
            return redirect()->route('login');
        }

        $role = strtolower(trim((string) $user->role));

        // Kompatibilitas sementara untuk akun lama sebelum data role dinormalisasi.
        if ($role === 'karyawan') {
            $role = 'admin';
        }

        $allowedRoles = array_map(fn ($item) => strtolower(trim($item)), $roles);

        if (!in_array($role, $allowedRoles, true)) {
            abort(403, 'Anda tidak memiliki hak akses untuk membuka halaman ini.');
        }

        return $next($request);
    }
}
