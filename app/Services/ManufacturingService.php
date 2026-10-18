<?php

namespace App\Services;

use App\Exceptions\ManufacturingException;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\ProductMovement;
use App\Models\ProductionTrack;
use App\Models\RawMaterialMovement;
use App\Models\RawMaterialOrder;
use App\Models\SalesOrder;
use App\Models\WorkCenter;
use App\Models\WorkOrder;
use App\Models\WorkOrderOperation;
use Illuminate\Support\Facades\DB;

class ManufacturingService
{
    public function releaseWorkOrder(WorkOrder $workOrder): void
    {
        if ($workOrder->status !== 'draft') {
            throw new ManufacturingException('يمكن إطلاق أوامر العمل المسودة فقط.');
        }

        $workOrder->load(['product.materials.rawMaterial']);
        $product = $workOrder->product;
        if (! $product) {
            throw new ManufacturingException('المنتج غير موجود.');
        }

        DB::transaction(function () use ($workOrder, $product) {
            foreach ($product->materials as $bomLine) {
                $required = (float) $bomLine->quantity_required * (float) $workOrder->quantity;
                $material = $bomLine->rawMaterial;
                if (! $material || $material->quantity_available < $required) {
                    $name = $material?->name ?? '#'.$bomLine->raw_material_id;
                    throw new ManufacturingException("الكمية المتاحة من {$name} غير كافية لإطلاق أمر العمل.");
                }
            }

            foreach ($product->materials as $bomLine) {
                $required = (float) $bomLine->quantity_required * (float) $workOrder->quantity;
                $material = $bomLine->rawMaterial;
                $material->decrement('quantity_available', $required);
                RawMaterialMovement::create([
                    'raw_material_id' => $material->id,
                    'movement_type' => 'out',
                    'amount' => $required,
                    'station' => 'production',
                    'batch_number' => $workOrder->number ?: 'WO-'.$workOrder->id,
                    'date' => now(),
                ]);
            }

            $centers = WorkCenter::query()
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get();

            if ($centers->isEmpty()) {
                throw new ManufacturingException('أضف مراكز عمل (محطات) قبل إطلاق الإنتاج.');
            }

            $sequence = 1;
            foreach ($centers as $center) {
                WorkOrderOperation::create([
                    'work_order_id' => $workOrder->id,
                    'work_center_id' => $center->id,
                    'sequence' => $sequence++,
                    'status' => 'pending',
                ]);
            }

            ProductionTrack::create([
                'product_id' => $product->id,
                'quantity' => (int) $workOrder->quantity,
                'status' => 'assembly',
                'start_date' => now(),
            ]);

            $workOrder->update([
                'status' => 'released',
                'released_at' => now(),
                'number' => $workOrder->number ?: 'WO-'.$workOrder->id,
            ]);
        });
    }

    public function startOperation(WorkOrderOperation $operation): void
    {
        if (! in_array($operation->status, ['pending'], true)) {
            throw new ManufacturingException('يمكن بدء العمليات المعلّقة فقط.');
        }

        $previous = WorkOrderOperation::query()
            ->where('work_order_id', $operation->work_order_id)
            ->where('sequence', '<', $operation->sequence)
            ->whereNotIn('status', ['completed', 'skipped'])
            ->exists();

        if ($previous) {
            throw new ManufacturingException('أكمل العملية السابقة أولاً.');
        }

        $operation->update([
            'status' => 'in_progress',
            'started_at' => now(),
        ]);

        $operation->workOrder?->update(['status' => 'in_progress']);
    }

    public function completeOperation(WorkOrderOperation $operation, float $qtyGood, float $qtyScrap = 0): void
    {
        if (! in_array($operation->status, ['pending', 'in_progress'], true)) {
            throw new ManufacturingException('هذه العملية مكتملة مسبقاً.');
        }

        $previous = WorkOrderOperation::query()
            ->where('work_order_id', $operation->work_order_id)
            ->where('sequence', '<', $operation->sequence)
            ->whereNotIn('status', ['completed', 'skipped'])
            ->exists();

        if ($previous) {
            throw new ManufacturingException('أكمل العملية السابقة أولاً.');
        }

        $operation->update([
            'status' => 'completed',
            'qty_good' => $qtyGood,
            'qty_scrap' => $qtyScrap,
            'started_at' => $operation->started_at ?? now(),
            'completed_at' => now(),
        ]);

        $workOrder = $operation->workOrder;
        if ($workOrder) {
            $workOrder->increment('qty_scrapped', $qtyScrap);
        }
    }

    public function completeWorkOrder(WorkOrder $workOrder): void
    {
        if (! in_array($workOrder->status, ['released', 'in_progress'], true)) {
            throw new ManufacturingException('لا يمكن إقفال أمر العمل في حالته الحالية.');
        }

        $pending = $workOrder->operations()->whereNotIn('status', ['completed', 'skipped'])->exists();
        if ($pending) {
            throw new ManufacturingException('أكمل كل عمليات الورشة قبل إقفال أمر العمل.');
        }

        $latestQuality = $workOrder->inspections()->latest('id')->first();
        if ($latestQuality && $latestQuality->result === 'fail') {
            throw new ManufacturingException('فحص الجودة راسب. عالج الخلل أو سجّل فحصاً ناجحاً قبل الإقفال.');
        }

        $goodQty = (float) $workOrder->quantity - (float) $workOrder->qty_scrapped;
        if ($goodQty < 0) {
            $goodQty = 0;
        }

        DB::transaction(function () use ($workOrder, $goodQty) {
            $product = $workOrder->product;
            $product->increment('quantity_on_hand', $goodQty);

            ProductMovement::create([
                'product_id' => $product->id,
                'station' => $workOrder->warehouse?->name ?: 'finished-goods',
                'stage' => 'completed',
                'start_date' => now(),
                'quantity' => (int) round($goodQty),
            ]);

            ProductionTrack::query()
                ->where('product_id', $product->id)
                ->whereNotIn('status', ['completed'])
                ->latest('id')
                ->first()
                ?->update([
                    'status' => 'completed',
                    'completion_date' => now(),
                ]);

            $workOrder->update([
                'status' => 'completed',
                'qty_completed' => $goodQty,
                'completed_at' => now(),
            ]);

            if ($workOrder->salesOrder && $workOrder->salesOrder->status === 'confirmed') {
                $workOrder->salesOrder->update(['status' => 'in_production']);
            }
        });
    }

    public function confirmSalesOrder(SalesOrder $order): void
    {
        if ($order->status !== 'draft') {
            throw new ManufacturingException('يمكن تأكيد الطلبات المسودة فقط.');
        }
        if ($order->items()->doesntExist()) {
            throw new ManufacturingException('أضف بنوداً للطلب قبل التأكيد.');
        }

        $order->recalculateTotal();
        $order->update([
            'status' => 'confirmed',
            'number' => $order->number ?: 'SO-'.$order->id,
        ]);
    }

    public function createWorkOrdersFromSalesOrder(SalesOrder $order): void
    {
        if (! in_array($order->status, ['confirmed', 'in_production'], true)) {
            throw new ManufacturingException('أكّد طلب البيع أولاً.');
        }

        foreach ($order->items as $item) {
            $exists = WorkOrder::query()
                ->where('sales_order_id', $order->id)
                ->where('product_id', $item->product_id)
                ->where('status', '!=', 'cancelled')
                ->exists();
            if ($exists) {
                continue;
            }

            $workOrder = WorkOrder::create([
                'product_id' => $item->product_id,
                'sales_order_id' => $order->id,
                'quantity' => $item->quantity,
                'status' => 'draft',
                'due_date' => $order->due_date,
                'notes' => 'من طلب البيع '.$order->number,
            ]);
            $workOrder->update(['number' => 'WO-'.$workOrder->id]);
        }

        $order->update(['status' => 'in_production']);
    }

    public function fulfillSalesOrder(SalesOrder $order): Invoice
    {
        if (! in_array($order->status, ['confirmed', 'in_production'], true)) {
            throw new ManufacturingException('لا يمكن تسليم الطلب في حالته الحالية.');
        }

        $order->load('items.product');

        return DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $product = $item->product;
                if ($product->quantity_on_hand < $item->quantity) {
                    throw new ManufacturingException("المخزون الجاهز من {$product->name} غير كافٍ للتسليم.");
                }
            }

            foreach ($order->items as $item) {
                $item->product->decrement('quantity_on_hand', $item->quantity);
                ProductMovement::create([
                    'product_id' => $item->product_id,
                    'station' => 'shipping',
                    'stage' => 'fulfilled',
                    'start_date' => now(),
                    'quantity' => (int) round(-$item->quantity),
                ]);
            }

            $order->recalculateTotal();
            $order->update(['status' => 'fulfilled']);

            return Invoice::create([
                'customer_id' => $order->customer_id,
                'sales_order_id' => $order->id,
                'status' => 'issued',
                'total' => $order->total,
                'issued_at' => now(),
                'number' => 'INV-'.$order->id,
            ]);
        });
    }

    public function markInvoicePaid(Invoice $invoice): void
    {
        if ($invoice->status === 'paid') {
            return;
        }

        $invoice->update([
            'status' => 'paid',
            'paid_at' => now(),
        ]);
    }

    public function receivePurchaseOrder(RawMaterialOrder $order): void
    {
        if ($order->status === 'received') {
            throw new ManufacturingException('تم استلام هذا الطلب مسبقاً.');
        }

        $order->load('items.rawMaterial');

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                if (! $item->rawMaterial) {
                    continue;
                }
                $item->rawMaterial->increment('quantity_available', $item->quantity);
                RawMaterialMovement::create([
                    'raw_material_id' => $item->raw_material_id,
                    'movement_type' => 'in',
                    'amount' => $item->quantity,
                    'station' => 'warehouse',
                    'batch_number' => 'PO-'.$order->id,
                    'date' => now(),
                ]);
            }

            $order->update(['status' => 'received']);
        });
    }
}
