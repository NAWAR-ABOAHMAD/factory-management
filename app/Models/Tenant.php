<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'domain',
        'subdomain',
        'is_active',
        'settings',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'settings' => 'array',
    ];

    public function homePageSettings(): HasOne
    {
        return $this->hasOne(HomePageSettings::class);
    }

    public function pages(): HasMany
    {
        return $this->hasMany(Page::class);
    }

    public static function findByDomain(string $domain): ?self
    {
        return static::where('domain', $domain)
            ->orWhere('subdomain', $domain)
            ->where('is_active', true)
            ->first();
    }
}
