<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductMovement extends Model
{
    protected $fillable = [
        'product_id',
        'station',
        'stage',
        'start_date',
        'quantity',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
