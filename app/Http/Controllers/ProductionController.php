<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductionTrack;
use App\Models\RawMaterialMovement;
use App\Support\TenantRules;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class ProductionController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view production', only: ['plan', 'track']),
            new Middleware('permission:create production', only: ['storePlan']),
        ];
    }

    public function plan()
    {
        return Inertia::render('Production/Plan', [
            'products' => Product::all(),
        ]);
    }

    public function storePlan(Request $request)
    {
        $validated = $request->validate([
            'product_id' => ['required', TenantRules::exists('products')],
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::with('materials.rawMaterial')->findOrFail($validated['product_id']);

        foreach ($product->materials as $material) {
            $requiredQuantity = $material->quantity_required * $validated['quantity'];
            if ($material->rawMaterial->quantity_available < $requiredQuantity) {
                return back()->withErrors([
                    'quantity' => 'الكمية المتاحة من '.$material->rawMaterial->name.' غير كافية',
                ]);
            }
        }

        DB::transaction(function () use ($product, $validated) {
            foreach ($product->materials as $material) {
                $requiredQuantity = $material->quantity_required * $validated['quantity'];
                $material->rawMaterial->decrement('quantity_available', $requiredQuantity);

                RawMaterialMovement::create([
                    'raw_material_id' => $material->raw_material_id,
                    'movement_type' => 'out',
                    'amount' => $requiredQuantity,
                    'station' => 'production',
                    'date' => now(),
                ]);
            }

            ProductionTrack::create([
                'product_id' => $product->id,
                'quantity' => $validated['quantity'],
                'status' => 'pending',
                'start_date' => now(),
            ]);
        });

        return redirect()->route('production.track')
            ->with('success', 'تم إنشاء خطة الإنتاج بنجاح');
    }

    public function track()
    {
        return Inertia::render('Production/Track', [
            'tracks' => ProductionTrack::with('product')->get(),
        ]);
    }
}
