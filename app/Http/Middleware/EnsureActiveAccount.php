<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Kalau akun dinonaktifkan/dikunci saat sedang login, sesi langsung diputus.
 */
class EnsureActiveAccount
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && ($user->status !== 'active' || ($user->branch_id && ! $user->branch?->is_active))) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['email' => 'Akun atau cabang Anda tidak aktif. Hubungi administrator.']);
        }

        return $next($request);
    }
}
