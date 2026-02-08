<?php

namespace App\Filament\Resources\RawMaterialMovementResource\Pages;

use App\Filament\Resources\RawMaterialMovementResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRawMaterialMovement extends EditRecord
{
    protected static string $resource = RawMaterialMovementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
