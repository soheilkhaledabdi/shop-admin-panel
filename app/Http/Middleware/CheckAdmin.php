<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class CheckAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $user = auth()->user();

        if (
            $user
            && (
                $user->is_superuser
                || $user->is_staff
                || (method_exists($user, 'hasAnyRole') && $user->hasAnyRole(['admin', 'super-admin', 'staff']))
            )
        ) {
            return $next($request);
        }

        return redirect()->route('login')->with('error', 'You do not have permission to access this page.');
    }
}
