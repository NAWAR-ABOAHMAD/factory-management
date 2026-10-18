<?php

namespace App\Filament\Resources\SalesOrderResource\Pages;

use App\Filament\Concerns\RunsManufacturingActions;
use App\Filament\Resources\SalesOrderResource;
use App\Services\ManufacturingService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSalesOrder extends EditRecord
{
    use RunsManufacturingActions;

    protected static string $resource = SalesOrderResource::class;

    protected function afterSave(): void
    {
        $this->record->recalculateTotal();
    }

    protected function getHeaderActions(): array
    {
        $isArabic = app()->getLocale() === 'ar';

        return [
            Actions\Action::make('confirm')
                ->label($isArabic ? 'تأكيد الطلب' : 'Confirm order')
                ->color('info')
                ->visible(fn () => $this->record->status === 'draft')
                ->action(function (): void {
                    $this->runManufacturing(
                        fn () => app(ManufacturingService::class)->confirmSalesOrder($this->record),
                        'تم تأكيد طلب البيع.',
                        'Sales order confirmed.',
                    );
                    $this->record->refresh();
                }),
            Actions\Action::make('createWorkOrders')
                ->label($isArabic ? 'إنشاء أوامر عمل' : 'Create work orders')
                ->color('warning')
                ->visible(fn () => in_array($this->record->status, ['confirmed', 'in_production'], true))
                ->action(function (): void {
                    $this->runManufacturing(
                        fn () => app(ManufacturingService::class)->createWorkOrdersFromSalesOrder($this->record),
                        'تم إنشاء أوامر العمل من طلب البيع.',
                        'Work orders created from the sales order.',
                    );
                    $this->record->refresh();
                }),
            Actions\Action::make('fulfill')
                ->label($isArabic ? 'تسليم وفوترة' : 'Fulfill & invoice')
                ->color('success')
                ->visible(fn () => in_array($this->record->status, ['confirmed', 'in_production'], true))
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->runManufacturing(
                        fn () => app(ManufacturingService::class)->fulfillSalesOrder($this->record),
                        'تم التسليم وإصدار الفاتورة.',
                        'Order fulfilled and invoice issued.',
                    );
                    $this->record->refresh();
                }),
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->status === 'draft'),
        ];
    }
}
