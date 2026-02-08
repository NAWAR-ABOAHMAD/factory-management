<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\RawMaterialOrder;
use App\Models\Supplier;
use App\Models\RawMaterial;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = RawMaterialOrder::with('supplier')->get();
        
        return Inertia::render('Orders/RawMaterials', [
            'orders' => $orders,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        $rawMaterials = RawMaterial::all();
        
        return Inertia::render('Orders/Create', [
            'suppliers' => $suppliers,
            'rawMaterials' => $rawMaterials,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => 'required|exists:suppliers,id',
            'order_date' => 'required|date',
            'expected_delivery_date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.raw_material_id' => 'required|exists:raw_materials,id',
            'items.*.quantity' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $order = RawMaterialOrder::create([
            'supplier_id' => $validated['supplier_id'],
            'status' => 'pending',
            'order_date' => $validated['order_date'],
            'expected_delivery_date' => $validated['expected_delivery_date'] ?? null,
            'total' => 0,
        ]);

        $total = 0;
        foreach ($validated['items'] as $item) {
            $itemTotal = $item['quantity'] * $item['unit_price'];
            $total += $itemTotal;
            
            $order->items()->create([
                'raw_material_id' => $item['raw_material_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['unit_price'],
                'total' => $itemTotal,
            ]);
        }

        $order->update(['total' => $total]);

        return redirect()->route('orders.index')
            ->with('success', 'تم إنشاء الطلب بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(RawMaterialOrder $order)
    {
        $order->load(['supplier', 'items.rawMaterial']);
        
        return Inertia::render('Orders/Show', [
            'order' => $order,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RawMaterialOrder $order)
    {
        $suppliers = Supplier::all();
        $rawMaterials = RawMaterial::all();
        $order->load('items');
        
        return Inertia::render('Orders/Edit', [
            'order' => $order,
            'suppliers' => $suppliers,
            'rawMaterials' => $rawMaterials,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RawMaterialOrder $order)
    {
        if ($request->has('status')) {
            $validated = $request->validate([
                'status' => 'required|in:pending,approved,received,cancelled',
            ]);

            $order->update($validated);

            // If order is received, add materials to stock
            if ($validated['status'] === 'received') {
                foreach ($order->items as $item) {
                    $item->rawMaterial->increment('quantity_available', $item->quantity);
                    
                    \App\Models\RawMaterialMovement::create([
                        'raw_material_id' => $item->raw_material_id,
                        'movement_type' => 'in',
                        'amount' => $item->quantity,
                        'station' => 'warehouse',
                        'batch_number' => 'ORDER-' . $order->id,
                        'date' => now(),
                    ]);
                }
            }

            if ($request->expectsJson()) {
                return response()->json(['success' => true, 'order' => $order->fresh(['supplier', 'items.rawMaterial'])]);
            }

            return redirect()->route('orders.show', $order)
                ->with('success', 'تم تحديث الطلب بنجاح');
        }

        // Handle other updates if needed
        return redirect()->route('orders.show', $order);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RawMaterialOrder $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'تم حذف الطلب بنجاح');
    }
}
