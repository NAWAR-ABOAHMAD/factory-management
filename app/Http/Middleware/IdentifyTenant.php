<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Tenant;

class IdentifyTenant
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $host = $request->getHost();
            
            // Extract domain (remove port if present)
            $domain = explode(':', $host)[0];
            
            // Try to find tenant by domain or subdomain
            $tenant = Tenant::findByDomain($domain);
            
            if ($tenant) {
                // Store tenant in request for later use
                $request->attributes->set('tenant', $tenant);
                app()->instance('tenant', $tenant);
            }
        } catch (\Exception $e) {
            // In testing environment, tables might not exist yet
            // Just continue without tenant identification
            if (!app()->environment('testing')) {
                throw $e;
            }
        }
        
        return $next($request);
    }
}
