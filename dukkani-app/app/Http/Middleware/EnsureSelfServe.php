<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Keeps the public signup routes dark until the launch flag is on. The routes
 * stay registered so route caching works, but every request gets a plain 404
 * while SELF_SERVE is off or the deployment is the demo bakery.
 */
class EnsureSelfServe
{
    public function handle(Request $request, Closure $next): Response
    {
        abort_unless(config('app.self_serve') && ! config('app.demo_mode'), 404);

        return $next($request);
    }
}
