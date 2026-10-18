<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Symfony\Component\HttpFoundation\Response;

class ForceInertiaExternalRedirect
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if (! $request->header('X-Inertia') || ! $response->isRedirection()) {
            return $response;
        }

        $location = $response->headers->get('Location');
        if (! $location) {
            return $response;
        }

        $path = parse_url($location, PHP_URL_PATH) ?: '';
        if (! str_starts_with($path, '/admin') && ! str_starts_with($path, '/factory')) {
            return $response;
        }

        return Inertia::location($location);
    }
}
