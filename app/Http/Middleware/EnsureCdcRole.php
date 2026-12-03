<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCdcRole
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isCdc()) {
            abort(403, 'CDC staff access required.');
        }

        return $next($request);
    }
}
