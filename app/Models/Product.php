<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Product extends Model
{
    protected $fillable = [
        'name',
        'description',
    ];

    public function materials(): HasMany
    {
        return $this->hasMany(ProductMaterial::class);
    }

    public function rawMaterials(): BelongsToMany
    {
        return $this->belongsToMany(RawMaterial::class, 'product_materials')
            ->withPivot('quantity_required')
            ->withTimestamps();
    }

    public function productionTracks(): HasMany
    {
        return $this->hasMany(ProductionTrack::class);
    }

    public function movements(): HasMany
    {
        return $this->hasMany(ProductMovement::class);
    }
}
