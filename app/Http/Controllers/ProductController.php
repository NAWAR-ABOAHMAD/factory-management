<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Product;
use App\Models\ProductMaterial;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        
        return Inertia::render('Products/Index', [
            'products' => $products,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Products/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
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

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        $materials = ProductMaterial::with('rawMaterial')->where('product_id', $product->id)->get();
        
        return Inertia::render('Products/Show', [
            'product' => $product,
            'materials' => $materials,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return Inertia::render('Products/Edit', [
            'product' => $product,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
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

    /**
     * Remove the specified resource from storage.
     */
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
        $rawMaterials = \App\Models\RawMaterial::all();
        
        return Inertia::render('Products/AddMaterial', [
            'product' => $product,
            'rawMaterials' => $rawMaterials,
        ]);
    }

    public function storeMaterial(Request $request, Product $product)
    {
        $validated = $request->validate([
            'raw_material_id' => 'required|exists:raw_materials,id',
            'quantity_required' => 'required|numeric|min:0.01',
        ]);

        // Check if material already exists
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
