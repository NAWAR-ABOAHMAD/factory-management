<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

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
        return static::query()
            ->where('is_active', true)
            ->where(function ($q) use ($domain) {
                $q->where('domain', $domain)->orWhere('subdomain', $domain);
            })
            ->first();
    }

    /**
     * Resolve tenant by subdomain, domain, or numeric id (for /t/{key} and ?tenant= previews).
     */
    public static function findByLookupKey(string $key): ?self
    {
        $key = trim($key);
        if ($key === '') {
            return null;
        }

        $base = static::query()->where('is_active', true);

        if (ctype_digit($key)) {
            $byId = (clone $base)->whereKey((int) $key)->first();
            if ($byId) {
                return $byId;
            }
        }

        return (clone $base)->where(function ($q) use ($key) {
            $q->where('subdomain', $key)->orWhere('domain', $key);
        })->first();
    }

    /**
     * Segment used in /t/{key} preview URLs (subdomain, else domain, else id).
     */
    public function previewPathKey(): string
    {
        if (filled($this->subdomain)) {
            return (string) $this->subdomain;
        }
        if (filled($this->domain)) {
            return (string) $this->domain;
        }

        return (string) $this->id;
    }

    /**
     * Local-friendly URL: always works on 127.0.0.1 (uses route /t/{key}).
     */
    public function visitorPreviewUrl(): string
    {
        return url('/t/'.$this->previewPathKey());
    }

    /**
     * Base URL for the tenant's public site (route /). Null if no domain or subdomain set.
     */
    public function visitorPublicUrl(): ?string
    {
        $appUrl = config('app.url') ?: 'http://localhost';
        $scheme = parse_url($appUrl, PHP_URL_SCHEME) ?: 'http';
        $host = parse_url($appUrl, PHP_URL_HOST) ?: 'localhost';
        $port = parse_url($appUrl, PHP_URL_PORT);
        $portSuffix = $port ? ':'.$port : '';

        if (filled($this->domain)) {
            return $scheme.'://'.$this->domain.$portSuffix;
        }

        if (filled($this->subdomain)) {
            return $scheme.'://'.$this->subdomain.'.'.$host.$portSuffix;
        }

        return null;
    }
}
