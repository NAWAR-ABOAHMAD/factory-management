<?php

namespace App\Filament\Resources\RawMaterialOrderResource\Pages;

use App\Filament\Concerns\RunsManufacturingActions;
use App\Filament\Resources\RawMaterialOrderResource;
use App\Services\ManufacturingService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRawMaterialOrder extends EditRecord
{
    use RunsManufacturingActions;

    protected static string $resource = RawMaterialOrderResource::class;

    protected function afterSave(): void
    {
        $this->record->update(['total' => $this->record->items()->sum('total')]);
    }

    protected function getHeaderActions(): array
    {
        $isArabic = app()->getLocale() === 'ar';

        return [
            Actions\Action::make('receive')
                ->label($isArabic ? 'استلام المواد' : 'Receive materials')
                ->color('success')
                ->visible(fn () => ! in_array($this->record->status, ['received', 'cancelled'], true))
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->runManufacturing(
                        fn () => app(ManufacturingService::class)->receivePurchaseOrder($this->record),
                        'تم استلام المواد وإضافة المخزون.',
                        'Materials received into stock.',
                    );
                    $this->record->refresh();
                }),
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->status !== 'received'),
        ];
    }
}
