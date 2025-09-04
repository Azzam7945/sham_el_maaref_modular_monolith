<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApisPassword
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $apiPassword = config('app.api_password');
        if (empty($request->header('X_API_Password')) || $request->header('X_API_Password') !== $apiPassword) {
            abort(403);
        }
        return $next($request);
    }
}
