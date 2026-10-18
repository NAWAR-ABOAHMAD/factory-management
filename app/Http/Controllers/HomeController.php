<?php

namespace App\Http\Controllers;

use App\Models\HomePageSettings;
use App\Models\Page;
use App\Models\Tenant;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    /**
     * "/" — platform marketing on localhost/APP_URL, factory landing on a custom tenant domain.
     */
    public function index()
    {
        $tenant = request()->attributes->get('tenant');
        if ($tenant instanceof Tenant) {
            return $this->renderTenantHome($tenant);
        }

        return $this->renderSystemHome();
    }

    /**
     * صفحة المصنع العامة — فقط تحت /t/{key} (أو بعد الدومين: example.com/t/slug).
     */
    public function tenantPreview(string $tenantKey)
    {
        $tenant = Tenant::findByLookupKey($tenantKey);
        abort_unless($tenant, 404);

        request()->session()->put('tenant_preview_id', $tenant->id);
        request()->attributes->set('tenant', $tenant);
        app()->instance('tenant', $tenant);

        return $this->renderTenantHome($tenant);
    }

    protected function renderSystemHome(): Response
    {
        $pages = Page::query()
            ->where('is_published', true)
            ->whereNull('tenant_id')
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'title']);

        return Inertia::render('Home', [
            'pages' => $pages,
        ]);
    }

    protected function renderTenantHome(Tenant $tenant): Response
    {
        $settings = HomePageSettings::getSettings($tenant->id);

        $pages = Page::query()
            ->where('is_published', true)
            ->where('tenant_id', $tenant->id)
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'title']);

        return Inertia::render('TenantHome', [
            'settings' => $settings,
            'pages' => $pages,
            'tenant' => $tenant,
            'homeUrl' => $this->tenantHomeUrl($tenant),
            'platformHomeUrl' => $this->platformHomeUrl(),
        ]);
    }

    protected function tenantHomeUrl(Tenant $tenant): string
    {
        if (request()->attributes->get('tenant_from_domain')) {
            return '/';
        }

        return $tenant->visitorPreviewUrl();
    }

    protected function platformHomeUrl(): string
    {
        return rtrim((string) config('app.url'), '/').'/';
    }
}
