<?php

namespace App\Filament\Concerns;

use App\Support\TenantContext;
use Illuminate\Database\Eloquent\Builder;

trait ScopesToCurrentTenant
{
    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        $tenantId = TenantContext::id();

        if (! $tenantId) {
            return $query->whereRaw('0 = 1');
        }

        return $query->where($query->getModel()->getTable().'.tenant_id', $tenantId);
    }
}
