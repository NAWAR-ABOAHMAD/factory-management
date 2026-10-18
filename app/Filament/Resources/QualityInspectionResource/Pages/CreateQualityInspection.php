<?php

namespace App\Filament\Resources\QualityInspectionResource\Pages;

use App\Filament\Resources\QualityInspectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateQualityInspection extends CreateRecord
{
    protected static string $resource = QualityInspectionResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['inspected_at'] ??= now();

        return $data;
    }
}
