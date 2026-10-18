<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QualityInspection extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'work_order_id',
        'result',
        'inspected_qty',
        'failed_qty',
        'notes',
        'inspected_at',
    ];

    protected $casts = [
        'inspected_qty' => 'decimal:2',
        'failed_qty' => 'decimal:2',
        'inspected_at' => 'datetime',
    ];

    public function workOrder(): BelongsTo
    {
        return $this->belongsTo(WorkOrder::class);
    }
}
