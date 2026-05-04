<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!$request->user()) {
            return redirect()
                ->route('login')
                ->with('error', 'Silakan login terlebih dahulu untuk melanjutkan.');
        }
        return $next($request);
    }
}
