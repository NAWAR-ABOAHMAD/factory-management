<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Page extends Model
{
    protected $fillable = [
        'tenant_id',
        'slug',
        'title',
        'content',
        'meta_title',
        'meta_description',
        'template',
        'sections',
        'is_published',
        'sort_order',
    ];

    protected $casts = [
        'sections' => 'array',
        'is_published' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public static function findBySlug(string $slug, ?int $tenantId = null): ?self
    {
        $query = static::where('slug', $slug)
            ->where('is_published', true);

        if ($tenantId) {
            $query->where('tenant_id', $tenantId);
        } else {
            $query->whereNull('tenant_id');
        }

        return $query->first();
    }
}
