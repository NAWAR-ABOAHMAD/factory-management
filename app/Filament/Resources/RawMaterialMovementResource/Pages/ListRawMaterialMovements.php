<?php

namespace App\Filament\Resources\RawMaterialMovementResource\Pages;

use App\Filament\Resources\RawMaterialMovementResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRawMaterialMovements extends ListRecords
{
    protected static string $resource = RawMaterialMovementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
