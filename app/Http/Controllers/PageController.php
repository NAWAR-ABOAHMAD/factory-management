<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Page;
use App\Models\HomePageSettings;

class PageController extends Controller
{
    public function show($slug)
    {
        $tenant = request()->attributes->get('tenant');
        $tenantId = $tenant ? $tenant->id : null;
        
        $page = Page::findBySlug($slug, $tenantId);
        
        if (!$page) {
            abort(404);
        }
        
        // Get navigation pages
        $pages = Page::where('is_published', true)
            ->when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'title']);
        
        // Get settings for header/footer
        $settings = HomePageSettings::getSettings($tenantId);
        
        return Inertia::render('Page', [
            'page' => $page,
            'pages' => $pages,
            'settings' => $settings,
            'tenant' => $tenant,
        ]);
    }
}
