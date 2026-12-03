<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/** Front desk and money screens (check-in, payments, invoices, doctor management) are closed to doctor logins. */
class NotDoctorOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_if($request->user()?->isDoctorOnly(), 403, __('common.doctor_scope'));

        return $next($request);
    }
}
