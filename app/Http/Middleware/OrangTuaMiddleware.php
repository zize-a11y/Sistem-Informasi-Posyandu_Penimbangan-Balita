<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class OrangTuaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check() && auth()->user()->role == 'orang_tua') {
            return $next($request);
        }
        return redirect('/login');
    }
}