<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateMerchant
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth('merchant')->check()) {
            return redirect()->route('merchant.login');
        }

        return $next($request);
    }
}
