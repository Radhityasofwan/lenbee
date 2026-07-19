<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RedirectByRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $redirectTo = auth()->user()->getDashboardRoute();
            return $request->is($redirectTo) ? $next($request) : redirect($redirectTo);
        }
        return $next($request);
    }
}