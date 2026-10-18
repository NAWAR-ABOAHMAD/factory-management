<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'name',
        'phone',
        'address',
        'rating',
    ];

    protected $casts = [
        'rating' => 'decimal:2',
    ];

    public function orders(): HasMany
    {
        return $this->hasMany(RawMaterialOrder::class);
    }
}
