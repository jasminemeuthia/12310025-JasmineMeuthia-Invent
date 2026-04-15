<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next, $role) {
    // Pastikan user login DAN rolenya sama (abaikan huruf besar/kecil)
    if (auth()->check() && strtolower(auth()->user()->role) == strtolower($role)) {
        return $next($request);
    }
    
    return redirect('/')->with('error', 'Akses ditolak.');
    }
}
