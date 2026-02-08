<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    protected $fillable = [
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
