<?php

namespace App\Filament\Resources\TenantUserResource\Pages;

use App\Filament\Resources\TenantUserResource;
use Filament\Resources\Pages\EditRecord;
use Spatie\Permission\Models\Role;

class EditTenantUser extends EditRecord
{
    protected static string $resource = TenantUserResource::class;

    protected int $roleId = 0;

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $firstRole = $this->record->roles()->first();
        $data['role_id'] = $firstRole?->id;

        return $data;
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->roleId = (int) ($data['role_id'] ?? 0);
        unset($data['role_id']);

        return $data;
    }

    protected function afterSave(): void
    {
        $role = Role::query()
            ->where('tenant_id', auth()->user()->tenant_id)
            ->whereKey($this->roleId)
            ->firstOrFail();

        $this->record->syncRoles([$role]);
    }
}
