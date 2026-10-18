<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RawMaterial extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'quantity_available',
        'unit',
        'min_quantity',
        'unit_cost',
    ];

    protected $casts = [
        'quantity_available' => 'decimal:2',
        'min_quantity' => 'decimal:2',
        'unit_cost' => 'decimal:2',
    ];

    public function movements(): HasMany
    {
        return $this->hasMany(RawMaterialMovement::class);
    }

    public function productMaterials(): HasMany
    {
        return $this->hasMany(ProductMaterial::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(RawMaterialOrderItem::class);
    }

    public function isLowStock(): bool
    {
        return $this->quantity_available <= $this->min_quantity;
    }
}
