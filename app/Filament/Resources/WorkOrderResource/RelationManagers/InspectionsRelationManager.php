<?php

namespace App\Filament\Resources\WorkOrderResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class InspectionsRelationManager extends RelationManager
{
    protected static string $relationship = 'inspections';

    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return app()->getLocale() === 'ar' ? 'فحوصات الجودة' : 'Quality inspections';
    }

    public function form(Form $form): Form
    {
        $isArabic = app()->getLocale() === 'ar';

        return $form
            ->schema([
                Forms\Components\Select::make('result')
                    ->required()
                    ->options([
                        'pass' => $isArabic ? 'ناجح' : 'Pass',
                        'fail' => $isArabic ? 'راسب' : 'Fail',
                    ])
                    ->label($isArabic ? 'النتيجة' : 'Result'),
                Forms\Components\TextInput::make('inspected_qty')
                    ->numeric()
                    ->required()
                    ->label($isArabic ? 'الكمية المفحوصة' : 'Inspected qty'),
                Forms\Components\TextInput::make('failed_qty')
                    ->numeric()
                    ->default(0)
                    ->label($isArabic ? 'الكمية المرفوضة' : 'Failed qty'),
                Forms\Components\Textarea::make('notes')
                    ->label($isArabic ? 'ملاحظات' : 'Notes'),
            ]);
    }

    public function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->recordTitleAttribute('result')
            ->columns([
                Tables\Columns\TextColumn::make('result')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'pass' ? 'success' : 'danger')
                    ->label($isArabic ? 'النتيجة' : 'Result'),
                Tables\Columns\TextColumn::make('inspected_qty')
                    ->numeric()
                    ->label($isArabic ? 'مفحوص' : 'Inspected'),
                Tables\Columns\TextColumn::make('failed_qty')
                    ->numeric()
                    ->label($isArabic ? 'مرفوض' : 'Failed'),
                Tables\Columns\TextColumn::make('inspected_at')
                    ->dateTime()
                    ->label($isArabic ? 'التاريخ' : 'When'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make()
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['inspected_at'] = now();

                        return $data;
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }
}
