<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Billing, accounting and clinic settings are for the clinic owner only. */
class OwnerOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless($request->user()?->hasRole('owner'), 403, 'This area is for the clinic owner.');

        return $next($request);
    }
}
