<?php

namespace App\Http\Middleware;

use Closure;

class CheckRole
{
    /**
     * Allow the request only when the authenticated user
     * has at least one of the permitted roles.
     *
     * Example:
     * middleware('role:Owner,Manager')
     */
    public function handle($request, Closure $next, ...$roles)
    {
        $user = $request->user();

        if (!$user) {
            return redirect('/login');
        }

        if (!$user->hasAnyRole($roles)) {
            abort(403, 'You do not have permission to access this page.');
        }

        return $next($request);
    }
}