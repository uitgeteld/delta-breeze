<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ModeratorOrAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user(); // <-- get the authenticated user

        if ($user && in_array($user->role, ['moderator', 'admin'])) {
            return $next($request);
        }

        abort(403, 'Unauthorized.');
    }
}
