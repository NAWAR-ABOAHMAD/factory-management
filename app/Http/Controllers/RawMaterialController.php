<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\RawMaterialMovement;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;

class RawMaterialController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view raw materials', only: ['index', 'show', 'createMovement']),
            new Middleware('permission:create raw materials', only: ['create', 'store']),
            new Middleware('permission:edit raw materials', only: ['edit', 'update', 'storeMovement']),
            new Middleware('permission:delete raw materials', only: ['destroy']),
        ];
    }

    public function index()
    {
        return Inertia::render('RawMaterials/Index', [
            'rawMaterials' => RawMaterial::all(),
        ]);
    }

    public function create()
    {
        return Inertia::render('RawMaterials/Create');
    }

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

    public function show(RawMaterial $rawMaterial)
    {
        return Inertia::render('RawMaterials/Show', [
            'rawMaterial' => $rawMaterial,
            'movements' => $rawMaterial->movements()->orderBy('date', 'desc')->get(),
        ]);
    }

    public function edit(RawMaterial $rawMaterial)
    {
        return Inertia::render('RawMaterials/Edit', [
            'rawMaterial' => $rawMaterial,
        ]);
    }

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

        RawMaterialMovement::create([
            'raw_material_id' => $rawMaterial->id,
            ...$validated,
        ]);

        if ($validated['movement_type'] === 'in') {
            $rawMaterial->increment('quantity_available', $validated['amount']);
        } else {
            $rawMaterial->decrement('quantity_available', $validated['amount']);
        }

        return redirect()->route('raw-materials.show', $rawMaterial)
            ->with('success', 'تم إضافة الحركة بنجاح');
    }
}
