<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();
        if (! $user || ! $user->is_active) {
            abort(403, 'Access denied.');
        }

        if ($user->hasRole('super_admin') || $user->hasAnyRole($roles)) {
            return $next($request);
        }

        abort(403, 'You do not have the required role to access this portal.');
    }
}
