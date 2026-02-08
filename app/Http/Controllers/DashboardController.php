<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\ProductionTrack;
use App\Models\RawMaterialOrder;

class DashboardController extends Controller
{
    public function index()
    {
        $lowStockMaterials = RawMaterial::whereColumn('quantity_available', '<=', 'min_quantity')->count();
        $totalProducts = Product::count();
        $activeProductions = ProductionTrack::whereNotIn('status', ['completed'])->count();
        $pendingOrders = RawMaterialOrder::where('status', 'pending')->count();

        return Inertia::render('Dashboard', [
            'stats' => [
                'lowStockMaterials' => $lowStockMaterials,
                'totalProducts' => $totalProducts,
                'activeProductions' => $activeProductions,
                'pendingOrders' => $pendingOrders,
            ],
        ]);
    }
}
