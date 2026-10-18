<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WorkOrder extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'product_id',
        'sales_order_id',
        'warehouse_id',
        'number',
        'quantity',
        'qty_completed',
        'qty_scrapped',
        'status',
        'due_date',
        'released_at',
        'completed_at',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'qty_completed' => 'decimal:2',
        'qty_scrapped' => 'decimal:2',
        'due_date' => 'date',
        'released_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class);
    }

    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    public function operations(): HasMany
    {
        return $this->hasMany(WorkOrderOperation::class)->orderBy('sequence');
    }

    public function inspections(): HasMany
    {
        return $this->hasMany(QualityInspection::class);
    }
}
