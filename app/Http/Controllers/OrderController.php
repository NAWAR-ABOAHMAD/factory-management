<?php

namespace App\Http\Controllers;

use App\Models\RawMaterial;
use App\Models\RawMaterialMovement;
use App\Models\RawMaterialOrder;
use App\Models\Supplier;
use App\Support\TenantRules;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Inertia\Inertia;

class OrderController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('permission:view orders', only: ['index', 'show']),
            new Middleware('permission:create orders', only: ['create', 'store']),
            new Middleware('permission:edit orders', only: ['edit', 'update']),
            new Middleware('permission:delete orders', only: ['destroy']),
        ];
    }

    public function index()
    {
        return Inertia::render('Orders/RawMaterials', [
            'orders' => RawMaterialOrder::with('supplier')->get(),
        ]);
    }

    public function create()
    {
        return Inertia::render('Orders/Create', [
            'suppliers' => Supplier::all(),
            'rawMaterials' => RawMaterial::all(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'supplier_id' => ['required', TenantRules::exists('suppliers')],
            'order_date' => 'required|date',
            'expected_delivery_date' => 'nullable|date',
            'items' => 'required|array|min:1',
            'items.*.raw_material_id' => ['required', TenantRules::exists('raw_materials')],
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

    public function show(RawMaterialOrder $order)
    {
        $order->load(['supplier', 'items.rawMaterial']);

        return Inertia::render('Orders/Show', [
            'order' => $order,
        ]);
    }

    public function edit(RawMaterialOrder $order)
    {
        $order->load('items');

        return Inertia::render('Orders/Edit', [
            'order' => $order,
            'suppliers' => Supplier::all(),
            'rawMaterials' => RawMaterial::all(),
        ]);
    }

    public function update(Request $request, RawMaterialOrder $order)
    {
        if ($request->has('status')) {
            $validated = $request->validate([
                'status' => 'required|in:pending,approved,received,cancelled',
            ]);

            $order->update($validated);

            if ($validated['status'] === 'received') {
                foreach ($order->items as $item) {
                    $item->rawMaterial->increment('quantity_available', $item->quantity);

                    RawMaterialMovement::create([
                        'raw_material_id' => $item->raw_material_id,
                        'movement_type' => 'in',
                        'amount' => $item->quantity,
                        'station' => 'warehouse',
                        'batch_number' => 'ORDER-'.$order->id,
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

        return redirect()->route('orders.show', $order);
    }

    public function destroy(RawMaterialOrder $order)
    {
        $order->delete();

        return redirect()->route('orders.index')
            ->with('success', 'تم حذف الطلب بنجاح');
    }
}
