<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePlanFeature
{
    public function handle(Request $request, Closure $next, string $feature): Response
    {
        abort_unless($request->user()?->hasPlanFeature($feature), 403, 'Esta función no está incluida en tu plan actual.');

        return $next($request);
    }
}
