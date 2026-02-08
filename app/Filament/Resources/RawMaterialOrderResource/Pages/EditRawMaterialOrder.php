<?php

namespace App\Filament\Resources\RawMaterialOrderResource\Pages;

use App\Filament\Resources\RawMaterialOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRawMaterialOrder extends EditRecord
{
    protected static string $resource = RawMaterialOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
