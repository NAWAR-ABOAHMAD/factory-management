<?php

namespace App\Filament\Resources\TenantRoleResource\Pages;

use App\Filament\Resources\TenantRoleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTenantRoles extends ListRecords
{
    protected static string $resource = TenantRoleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
