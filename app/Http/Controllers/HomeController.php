<?php

namespace App\Http\Controllers;

use App\Models\HomePageSettings;
use App\Models\Page;
use App\Models\Tenant;
use Inertia\Inertia;

class HomeController extends Controller
{
    public function index()
    {
        $tenant = request()->attributes->get('tenant');

        return $this->renderHome($tenant);
    }

    /**
     * Open tenant home via /t/{key} (works on 127.0.0.1 — sets session for /page/...).
     */
    public function tenantPreview(string $tenantKey)
    {
        $tenant = Tenant::findByLookupKey($tenantKey);
        abort_unless($tenant, 404);

        request()->session()->put('tenant_preview_id', $tenant->id);
        request()->attributes->set('tenant', $tenant);
        app()->instance('tenant', $tenant);

        return $this->renderHome($tenant);
    }

    protected function renderHome(?Tenant $tenant)
    {
        $tenantId = $tenant ? $tenant->id : null;

        $settings = HomePageSettings::getSettings($tenantId);

        $pages = Page::where('is_published', true)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId))
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'title']);

        return Inertia::render('Home', [
            'settings' => $settings,
            'pages' => $pages,
            'tenant' => $tenant,
        ]);
    }
}
