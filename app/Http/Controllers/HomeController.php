<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\HomePageSettings;
use App\Models\Page;

class HomeController extends Controller
{
    public function index()
    {
        $tenant = request()->attributes->get('tenant');
        $tenantId = $tenant ? $tenant->id : null;
        
        $settings = HomePageSettings::getSettings($tenantId);
        
        // Get navigation pages
        $pages = Page::where('is_published', true)
            ->when($tenantId, fn($q) => $q->where('tenant_id', $tenantId))
            ->orderBy('sort_order')
            ->get(['id', 'slug', 'title']);
        
        return Inertia::render('Home', [
            'settings' => $settings,
            'pages' => $pages,
            'tenant' => $tenant,
        ]);
    }
}
