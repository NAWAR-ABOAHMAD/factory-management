<?php

namespace App\Http\Controllers;

use App\Models\HomePageSettings;
use App\Models\Page;
use App\Models\Tenant;
use App\Support\SafeHtml;
use Inertia\Inertia;

class PageController extends Controller
{
    public function show($slug)
    {
        $tenant = request()->attributes->get('tenant');
        $tenantId = $tenant instanceof Tenant ? $tenant->id : null;

        $page = Page::findBySlug($slug, $tenantId);

        if (! $page) {
            abort(404);
        }

        $pages = Page::query()
            ->where('is_published', true)
            ->when($tenantId, fn ($q) => $q->where('tenant_id', $tenantId), fn ($q) => $q->whereNull('tenant_id'))
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'title']);

        $settings = $tenantId !== null ? HomePageSettings::getSettings($tenantId) : null;

        $homeUrl = '/';
        $platformHomeUrl = rtrim((string) config('app.url'), '/').'/';
        if ($tenant instanceof Tenant) {
            $homeUrl = request()->attributes->get('tenant_from_domain')
                ? '/'
                : $tenant->visitorPreviewUrl();
        }

        $pagePayload = $page->toArray();
        $pagePayload['content'] = SafeHtml::sanitize($page->content);

        return Inertia::render('Page', [
            'page' => $pagePayload,
            'pages' => $pages,
            'settings' => $settings,
            'tenant' => $tenant,
            'homeUrl' => $homeUrl,
            'platformHomeUrl' => $platformHomeUrl,
        ]);
    }
}
