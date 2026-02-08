<?php

namespace App\Filament\Resources\TenantRegistrationRequestResource\Pages;

use App\Filament\Resources\TenantRegistrationRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTenantRegistrationRequest extends CreateRecord
{
    protected static string $resource = TenantRegistrationRequestResource::class;
}
