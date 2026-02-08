<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\RawMaterial;
use App\Models\RawMaterialMovement;

class RawMaterialController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $rawMaterials = RawMaterial::all();
        
        return Inertia::render('RawMaterials/Index', [
            'rawMaterials' => $rawMaterials,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('RawMaterials/Create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity_available' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'min_quantity' => 'required|numeric|min:0',
        ]);

        RawMaterial::create($validated);

        return redirect()->route('raw-materials.index')
            ->with('success', 'تم إضافة المادة الخام بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(RawMaterial $rawMaterial)
    {
        $movements = $rawMaterial->movements()->orderBy('date', 'desc')->get();
        
        return Inertia::render('RawMaterials/Show', [
            'rawMaterial' => $rawMaterial,
            'movements' => $movements,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RawMaterial $rawMaterial)
    {
        return Inertia::render('RawMaterials/Edit', [
            'rawMaterial' => $rawMaterial,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RawMaterial $rawMaterial)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'quantity_available' => 'required|numeric|min:0',
            'unit' => 'required|string|max:50',
            'min_quantity' => 'required|numeric|min:0',
        ]);

        $rawMaterial->update($validated);

        return redirect()->route('raw-materials.index')
            ->with('success', 'تم تحديث المادة الخام بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RawMaterial $rawMaterial)
    {
        $rawMaterial->delete();

        return redirect()->route('raw-materials.index')
            ->with('success', 'تم حذف المادة الخام بنجاح');
    }

    public function createMovement(RawMaterial $rawMaterial)
    {
        return Inertia::render('RawMaterials/AddMovement', [
            'rawMaterial' => $rawMaterial,
        ]);
    }

    public function storeMovement(Request $request, RawMaterial $rawMaterial)
    {
        $validated = $request->validate([
            'movement_type' => 'required|in:in,out',
            'amount' => 'required|numeric|min:0.01',
            'station' => 'nullable|string|max:255',
            'batch_number' => 'nullable|string|max:255',
            'date' => 'required|date',
        ]);

        $movement = RawMaterialMovement::create([
            'raw_material_id' => $rawMaterial->id,
            ...$validated,
        ]);

        // Update material quantity
        if ($validated['movement_type'] === 'in') {
            $rawMaterial->increment('quantity_available', $validated['amount']);
        } else {
            $rawMaterial->decrement('quantity_available', $validated['amount']);
        }

        return redirect()->route('raw-materials.show', $rawMaterial)
            ->with('success', 'تم إضافة الحركة بنجاح');
    }
}
