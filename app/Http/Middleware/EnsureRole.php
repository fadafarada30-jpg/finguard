<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Pemakaian di route:  EnsureRole::class . ':staff,branch_admin'
 * Role yang tidak cocok -> 403 dan tercatat di audit log.
 */
class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user || ! $user->hasRole(...$roles)) {
            AuditLog::record(
                action: 'access.denied',
                status: 'denied',
                details: 'Akses ke /' . ltrim($request->path(), '/') . ' ditolak (role tidak sesuai)',
            );
            abort(403, 'Anda tidak berhak mengakses halaman ini.');
        }

        return $next($request);
    }
}
