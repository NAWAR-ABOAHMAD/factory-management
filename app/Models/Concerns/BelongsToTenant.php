<?php

namespace App\Models\Concerns;

use App\Models\Tenant;
use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use RuntimeException;

trait BelongsToTenant
{
    public static function bootBelongsToTenant(): void
    {
        static::addGlobalScope('tenant', function (Builder $query) {
            $tenantId = TenantContext::id();
            $column = $query->getModel()->getTable().'.tenant_id';

            if ($tenantId === null) {
                $query->whereRaw('0 = 1');

                return;
            }

            $query->where($column, $tenantId);
        });

        static::creating(function (Model $model): void {
            if (! empty($model->tenant_id)) {
                return;
            }

            $tenantId = TenantContext::id();
            if (! $tenantId) {
                throw new RuntimeException('Cannot create '.static::class.' without a tenant context.');
            }

            $model->tenant_id = $tenantId;
        });
    }

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
