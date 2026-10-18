<?php

namespace App\Filament\Resources\WorkOrderResource\RelationManagers;

use App\Filament\Concerns\RunsManufacturingActions;
use App\Models\WorkOrderOperation;
use App\Services\ManufacturingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class OperationsRelationManager extends RelationManager
{
    use RunsManufacturingActions;

    protected static string $relationship = 'operations';

    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return app()->getLocale() === 'ar' ? 'عمليات الورشة' : 'Shop-floor operations';
    }

    public function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->recordTitleAttribute('sequence')
            ->columns([
                Tables\Columns\TextColumn::make('sequence')
                    ->label($isArabic ? 'الترتيب' : 'Seq'),
                Tables\Columns\TextColumn::make('workCenter.name')
                    ->label($isArabic ? 'مركز العمل' : 'Work center'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->label($isArabic ? 'الحالة' : 'Status'),
                Tables\Columns\TextColumn::make('qty_good')
                    ->numeric()
                    ->label($isArabic ? 'سليم' : 'Good'),
                Tables\Columns\TextColumn::make('qty_scrap')
                    ->numeric()
                    ->label($isArabic ? 'هالك' : 'Scrap'),
            ])
            ->headerActions([])
            ->actions([
                Tables\Actions\Action::make('start')
                    ->label($isArabic ? 'بدء' : 'Start')
                    ->visible(fn (WorkOrderOperation $record) => $record->status === 'pending')
                    ->action(function (WorkOrderOperation $record): void {
                        $this->runManufacturing(
                            fn () => app(ManufacturingService::class)->startOperation($record),
                            'بدأت العملية.',
                            'Operation started.',
                        );
                    }),
                Tables\Actions\Action::make('complete')
                    ->label($isArabic ? 'إكمال' : 'Complete')
                    ->visible(fn (WorkOrderOperation $record) => in_array($record->status, ['pending', 'in_progress'], true))
                    ->form([
                        Forms\Components\TextInput::make('qty_good')
                            ->numeric()
                            ->required()
                            ->default(fn () => $this->getOwnerRecord()->quantity)
                            ->label($isArabic ? 'كمية سليمة' : 'Good qty'),
                        Forms\Components\TextInput::make('qty_scrap')
                            ->numeric()
                            ->default(0)
                            ->label($isArabic ? 'هالك' : 'Scrap'),
                    ])
                    ->action(function (WorkOrderOperation $record, array $data): void {
                        $this->runManufacturing(
                            fn () => app(ManufacturingService::class)->completeOperation(
                                $record,
                                (float) $data['qty_good'],
                                (float) ($data['qty_scrap'] ?? 0),
                            ),
                            'اكتملت العملية.',
                            'Operation completed.',
                        );
                    }),
            ]);
    }

    public function isReadOnly(): bool
    {
        return false;
    }
}
