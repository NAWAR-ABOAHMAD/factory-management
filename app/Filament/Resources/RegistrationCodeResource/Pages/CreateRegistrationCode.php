<?php

namespace App\Filament\Resources\RegistrationCodeResource\Pages;

use App\Filament\Resources\RegistrationCodeResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateRegistrationCode extends CreateRecord
{
    protected static string $resource = RegistrationCodeResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['created_by'] = auth()->id();
        
        // Generate code if not provided
        if (empty($data['code'])) {
            $data['code'] = \App\Models\RegistrationCode::generate();
        }
        
        return $data;
    }
}
