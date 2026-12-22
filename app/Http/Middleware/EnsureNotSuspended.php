<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotSuspended
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->is_suspended) {
            abort(403, 'Akun kamu sedang disuspend. Hubungi admin bila ini keliru.');
        }

        return $next($request);
    }
}
