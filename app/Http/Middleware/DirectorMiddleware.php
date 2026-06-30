<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DirectorMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && auth()->user()->role === 'direktur') {
            return $next($request);
        }
        
        abort(403, 'Akses ditolak. Hanya direktur yang dapat mengakses halaman ini.');
    }
}