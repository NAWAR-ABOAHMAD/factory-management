<?php

namespace App\Filament\Resources\RawMaterialOrderResource\Pages;

use App\Filament\Resources\RawMaterialOrderResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRawMaterialOrders extends ListRecords
{
    protected static string $resource = RawMaterialOrderResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
