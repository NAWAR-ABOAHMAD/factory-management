<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\ProductionTrack;
use App\Models\ProductMaterial;
use App\Models\RawMaterial;
use App\Models\RawMaterialMovement;
use Illuminate\Support\Facades\DB;

class ProductionController extends Controller
{
    public function plan()
    {
        $products = Product::all();
        
        return Inertia::render('Production/Plan', [
            'products' => $products,
        ]);
    }

    public function storePlan(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::with('materials.rawMaterial')->findOrFail($validated['product_id']);
        
        // Check if materials are available
        foreach ($product->materials as $material) {
            $requiredQuantity = $material->quantity_required * $validated['quantity'];
            if ($material->rawMaterial->quantity_available < $requiredQuantity) {
                return back()->withErrors([
                    'quantity' => 'الكمية المتاحة من ' . $material->rawMaterial->name . ' غير كافية'
                ]);
            }
        }

        DB::transaction(function () use ($product, $validated) {
            // Deduct materials
            foreach ($product->materials as $material) {
                $requiredQuantity = $material->quantity_required * $validated['quantity'];
                $material->rawMaterial->decrement('quantity_available', $requiredQuantity);
                
                // Record movement
                RawMaterialMovement::create([
                    'raw_material_id' => $material->raw_material_id,
                    'movement_type' => 'out',
                    'amount' => $requiredQuantity,
                    'station' => 'production',
                    'date' => now(),
                ]);
            }

            // Create production track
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
        $tracks = ProductionTrack::with('product')->get();
        
        return Inertia::render('Production/Track', [
            'tracks' => $tracks,
        ]);
    }
}
