<?php

namespace App\Support;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Exists;

final class TenantRules
{
    public static function exists(string $table, string $column = 'id'): Exists
    {
        $tenantId = TenantContext::id() ?? 0;

        return Rule::exists($table, $column)->where('tenant_id', $tenantId);
    }
}
