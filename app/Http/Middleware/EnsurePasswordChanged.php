<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Setelah admin mereset sandi, pengguna hanya boleh membuka halaman ganti sandi dan keluar,
 * sampai sandi sementaranya diganti.
 */
class EnsurePasswordChanged
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password && ! $request->routeIs('account.password.*', 'logout')) {
            return redirect()->route('account.password.edit')
                ->with('status', 'Ganti sandi sementara Anda lebih dulu untuk melanjutkan.');
        }

        return $next($request);
    }
}
