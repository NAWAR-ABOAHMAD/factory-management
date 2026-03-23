<?php

namespace App\Http\Middleware;

use App\Models\Tenant;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IdentifyTenant
{
    public function handle(Request $request, Closure $next): Response
    {
        try {
            if ($request->query('clear_tenant')) {
                $request->session()->forget('tenant_preview_id');
            }

            $host = $request->getHost();
            $domain = explode(':', $host)[0];

            $tenant = Tenant::findByDomain($domain);

            if ($tenant) {
                $request->session()->forget('tenant_preview_id');
                $this->bindTenant($request, $tenant);

                return $next($request);
            }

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
        } catch (\Exception $e) {
            if (! app()->environment('testing')) {
                throw $e;
            }
        }

        return $next($request);
    }

    protected function bindTenant(Request $request, Tenant $tenant): void
    {
        $request->attributes->set('tenant', $tenant);
        app()->instance('tenant', $tenant);
    }
}
