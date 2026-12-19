<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffGudangMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user() || $request->user()->role !== 'staff_gudang') {
            abort(403, 'Akses ditolak. Halaman ini khusus Staff Gudang.');
        }

        return $next($request);
    }
}
