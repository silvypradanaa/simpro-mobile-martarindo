<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class FieldMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check() && in_array(auth()->user()->role, ['supervisor', 'mandor'])) {
            return $next($request);
        }
        
        abort(403, 'Akses ditolak. Hanya supervisor/mandor yang dapat mengakses halaman ini.');
    }
}