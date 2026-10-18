<?php

namespace App\Filament\Resources\WorkOrderResource\Pages;

use App\Filament\Concerns\RunsManufacturingActions;
use App\Filament\Resources\WorkOrderResource;
use App\Services\ManufacturingService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditWorkOrder extends EditRecord
{
    use RunsManufacturingActions;

    protected static string $resource = WorkOrderResource::class;

    protected function getHeaderActions(): array
    {
        $isArabic = app()->getLocale() === 'ar';

        return [
            Actions\Action::make('release')
                ->label($isArabic ? 'إطلاق للإنتاج' : 'Release to production')
                ->color('warning')
                ->visible(fn () => $this->record->status === 'draft')
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->runManufacturing(
                        fn () => app(ManufacturingService::class)->releaseWorkOrder($this->record),
                        'تم إطلاق أمر العمل واستهلاك المواد.',
                        'Work order released and materials consumed.',
                    );
                    $this->refreshFormData(['status', 'released_at', 'number']);
                    $this->record->refresh();
                }),
            Actions\Action::make('complete')
                ->label($isArabic ? 'إقفال الأمر' : 'Complete work order')
                ->color('success')
                ->visible(fn () => in_array($this->record->status, ['released', 'in_progress'], true))
                ->requiresConfirmation()
                ->action(function (): void {
                    $this->runManufacturing(
                        fn () => app(ManufacturingService::class)->completeWorkOrder($this->record),
                        'تم إقفال أمر العمل وإضافة المخزون الجاهز.',
                        'Work order completed and finished goods added.',
                    );
                    $this->record->refresh();
                }),
            Actions\DeleteAction::make()
                ->visible(fn () => $this->record->status === 'draft'),
        ];
    }
}
