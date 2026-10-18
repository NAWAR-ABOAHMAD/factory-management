<?php

namespace App\Filament\Resources\TenantUserResource\Pages;

use App\Filament\Resources\TenantUserResource;
use Filament\Resources\Pages\CreateRecord;
use Spatie\Permission\Models\Role;

class CreateTenantUser extends CreateRecord
{
    protected static string $resource = TenantUserResource::class;

    protected int $roleId = 0;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->roleId = (int) ($data['role_id'] ?? 0);
        unset($data['role_id']);

        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['is_super_admin'] = false;

        return $data;
    }

    protected function handleRecordCreation(array $data): \Illuminate\Database\Eloquent\Model
    {
        return \App\Models\User::provision($data);
    }

    protected function afterCreate(): void
    {
        $role = Role::query()
            ->where('tenant_id', auth()->user()->tenant_id)
            ->whereKey($this->roleId)
            ->firstOrFail();

        $this->record->syncRoles([$role]);
    }
}
