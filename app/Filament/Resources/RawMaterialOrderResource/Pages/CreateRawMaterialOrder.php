<?php

namespace App\Filament\Resources\RawMaterialOrderResource\Pages;

use App\Filament\Resources\RawMaterialOrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRawMaterialOrder extends CreateRecord
{
    protected static string $resource = RawMaterialOrderResource::class;

    protected function afterCreate(): void
    {
        $this->record->update(['total' => $this->record->items()->sum('total')]);
    }
}
