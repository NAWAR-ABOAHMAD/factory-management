<?php

namespace App\Filament\Resources\SalesOrderResource\Pages;

use App\Filament\Resources\SalesOrderResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSalesOrder extends CreateRecord
{
    protected static string $resource = SalesOrderResource::class;

    protected function afterCreate(): void
    {
        if (! $this->record->number) {
            $this->record->update(['number' => 'SO-'.$this->record->id]);
        }
        $this->record->recalculateTotal();
    }
}
