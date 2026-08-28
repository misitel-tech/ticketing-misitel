<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForcePasswordChange
{
    /**
     * Redirect to the "change password" page if the logged-in user still has
     * must_change_password = true. Excludes the password-change route itself
     * and the logout route to avoid a redirect loop.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->must_change_password
            && ! $request->routeIs('profile.password.force')
            && ! $request->routeIs('profile.password.force.update')
            && ! $request->routeIs('logout')) {
            return redirect()->route('profile.password.force');
        }

        return $next($request);
    }
}
