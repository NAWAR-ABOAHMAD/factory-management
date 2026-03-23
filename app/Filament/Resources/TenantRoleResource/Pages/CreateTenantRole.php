<?php

namespace App\Filament\Resources\TenantRoleResource\Pages;

use App\Filament\Resources\TenantRoleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTenantRole extends CreateRecord
{
    protected static string $resource = TenantRoleResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['guard_name'] = 'web';
        $data['tenant_id'] = auth()->user()->tenant_id;

        return $data;
    }
}
