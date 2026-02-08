<?php

namespace App\Filament\Resources\TenantRegistrationRequestResource\Pages;

use App\Filament\Resources\TenantRegistrationRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTenantRegistrationRequest extends EditRecord
{
    protected static string $resource = TenantRegistrationRequestResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
