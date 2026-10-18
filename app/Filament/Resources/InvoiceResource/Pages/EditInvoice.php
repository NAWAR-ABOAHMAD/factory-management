<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Concerns\RunsManufacturingActions;
use App\Filament\Resources\InvoiceResource;
use App\Services\ManufacturingService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    use RunsManufacturingActions;

    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        $isArabic = app()->getLocale() === 'ar';

        return [
            Actions\Action::make('markPaid')
                ->label($isArabic ? 'تسجيل الدفع' : 'Mark paid')
                ->color('success')
                ->visible(fn () => $this->record->status !== 'paid')
                ->action(function (): void {
                    $this->runManufacturing(
                        fn () => app(ManufacturingService::class)->markInvoicePaid($this->record),
                        'تم تسجيل الفاتورة كمدفوعة.',
                        'Invoice marked as paid.',
                    );
                    $this->record->refresh();
                }),
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->status === 'draft'),
        ];
    }
}
