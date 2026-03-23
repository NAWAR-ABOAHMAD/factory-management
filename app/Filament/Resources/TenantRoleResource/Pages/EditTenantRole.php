<?php

namespace App\Filament\Resources\TenantRoleResource\Pages;

use App\Filament\Resources\TenantRoleResource;
use App\Support\FactoryRoles;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTenantRole extends EditRecord
{
    protected static string $resource = TenantRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->name !== FactoryRoles::OWNER),
        ];
    }
}
