<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomePageSettings extends Model
{
    protected $fillable = [
        'tenant_id',
        'hero_title',
        'hero_subtitle',
        'hero_description',
        'hero_logo',
        'hero_background_color',
        'hero_text_color',
        'features',
        'about_title',
        'about_content',
        'about_image',
        'stats',
        'footer_text',
        'footer_background_color',
        'footer_text_color',
        'primary_color',
        'secondary_color',
        'show_features',
        'show_about',
        'show_stats',
    ];

    protected $casts = [
        'features' => 'array',
        'stats' => 'array',
        'show_features' => 'boolean',
        'show_about' => 'boolean',
        'show_stats' => 'boolean',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public static function getSettings(?int $tenantId = null)
    {
        $query = static::query();
        
        if ($tenantId) {
            $query->where('tenant_id', $tenantId);
        }
        
        $settings = $query->first();
        
        if (!$settings) {
            $settings = static::create([
                'tenant_id' => $tenantId,
                'hero_title' => 'Welcome to Factory Management',
                'hero_subtitle' => 'Manage your factory efficiently',
                'hero_description' => 'Streamline your operations with our comprehensive factory management system.',
                'primary_color' => '#4F46E5',
                'secondary_color' => '#10B981',
            ]);
        }
        
        return $settings;
    }
}
