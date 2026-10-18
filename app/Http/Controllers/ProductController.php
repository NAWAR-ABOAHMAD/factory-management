<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\RawMaterial;
use App\Support\TenantRules;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;

class ProductController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view products', only: ['index', 'show', 'materials']),
            new Middleware('permission:create products', only: ['create', 'store']),
            new Middleware('permission:edit products', only: ['edit', 'update', 'createMaterial', 'storeMaterial']),
            new Middleware('permission:delete products', only: ['destroy', 'destroyMaterial']),
        ];
    }

    public function index()
    {
        return Inertia::render('Products/Index', [
            'products' => Product::all(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Products/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Product::create($validated);

        return redirect()->route('products.index')
            ->with('success', 'تم إضافة المنتج بنجاح');
    }

    public function show(Product $product)
    {
        $materials = ProductMaterial::with('rawMaterial')->where('product_id', $product->id)->get();

        return Inertia::render('Products/Show', [
            'product' => $product,
            'materials' => $materials,
        ]);
    }

    public function edit(Product $product)
    {
        return Inertia::render('Products/Edit', [
            'product' => $product,
        ]);
    }

    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $product->update($validated);

        return redirect()->route('products.index')
            ->with('success', 'تم تحديث المنتج بنجاح');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()->route('products.index')
            ->with('success', 'تم حذف المنتج بنجاح');
    }

    public function materials(Product $product)
    {
        $materials = ProductMaterial::with('rawMaterial')->where('product_id', $product->id)->get();

        return Inertia::render('Products/Materials', [
            'product' => $product,
            'materials' => $materials,
        ]);
    }

    public function createMaterial(Product $product)
    {
        return Inertia::render('Products/AddMaterial', [
            'product' => $product,
            'rawMaterials' => RawMaterial::all(),
        ]);
    }

    public function storeMaterial(Request $request, Product $product)
    {
        $validated = $request->validate([
            'raw_material_id' => ['required', TenantRules::exists('raw_materials')],
            'quantity_required' => 'required|numeric|min:0.01',
        ]);

        $existing = ProductMaterial::where('product_id', $product->id)
            ->where('raw_material_id', $validated['raw_material_id'])
            ->first();

        if ($existing) {
            $existing->update(['quantity_required' => $validated['quantity_required']]);
        } else {
            ProductMaterial::create([
                'product_id' => $product->id,
                ...$validated,
            ]);
        }

        return redirect()->route('products.show', $product)
            ->with('success', 'تم إضافة المادة بنجاح');
    }

    public function destroyMaterial(Product $product, ProductMaterial $material)
    {
        if ($material->product_id !== $product->id) {
            abort(404);
        }

        $material->delete();

        return redirect()->route('products.show', $product)
            ->with('success', 'تم حذف المادة بنجاح');
    }
}
