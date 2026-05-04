<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class GuestMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->user()) {
            return redirect()->route('catalog.index');
        }
        return $next($request);
    }
}
