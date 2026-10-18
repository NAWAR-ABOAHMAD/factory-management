<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        TenantContext::reset();

        if ($request->query('clear_tenant')) {
            $request->session()->forget('tenant_preview_id');
        }

        $host = $request->getHost();
        $domain = explode(':', $host)[0];
        $tenantFromDomain = Tenant::findByDomain($domain);
        $isHome = $request->routeIs('home') || $request->path() === '' || $request->path() === '/';

        if ($isHome) {
            if ($tenantFromDomain && ! $this->isPlatformHost($domain)) {
                $this->bindTenant($request, $tenantFromDomain, fromDomain: true);
            }

            return $next($request);
        }

        if ($tenantFromDomain) {
            $request->session()->forget('tenant_preview_id');
            $this->bindTenant($request, $tenantFromDomain, fromDomain: true);

            return $next($request);
        }

        $tenant = null;

        if ($request->filled('tenant')) {
            $tenant = Tenant::findByLookupKey((string) $request->query('tenant'));
        }

        if (! $tenant && $request->filled('tenant_id')) {
            $tenant = Tenant::query()
                ->where('is_active', true)
                ->find((int) $request->query('tenant_id'));
        }

        if (! $tenant && $request->session()->has('tenant_preview_id')) {
            $tenant = Tenant::query()
                ->where('is_active', true)
                ->find($request->session()->get('tenant_preview_id'));
        }

        if ($tenant) {
            $this->bindTenant($request, $tenant);
            $request->session()->put('tenant_preview_id', $tenant->id);
        }

        return $next($request);
    }

    protected function bindTenant(Request $request, Tenant $tenant, bool $fromDomain = false): void
    {
        $request->attributes->set('tenant', $tenant);
        $request->attributes->set('tenant_from_domain', $fromDomain);
        app()->instance('tenant', $tenant);
    }

    protected function isPlatformHost(string $domain): bool
    {
        $local = ['localhost', '127.0.0.1', '::1'];
        if (in_array($domain, $local, true)) {
            return true;
        }

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);

        return is_string($appHost) && strcasecmp($appHost, $domain) === 0;
    }
}
