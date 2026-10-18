<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\QualityInspectionResource\Pages;
use App\Models\QualityInspection;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class QualityInspectionResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = QualityInspection::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?int $navigationSort = 3;

    protected static function getFactoryViewPermission(): string
    {
        return 'view quality';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::mes();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'فحص الجودة' : 'Quality';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'فحص جودة' : 'Quality inspection';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();
    }

    public static function form(Form $form): Form
    {
        $isArabic = app()->getLocale() === 'ar';

        return $form
            ->schema([
                Forms\Components\Select::make('work_order_id')
                    ->relationship('workOrder', 'number')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label($isArabic ? 'أمر العمل' : 'Work order'),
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
                Forms\Components\DateTimePicker::make('inspected_at')
                    ->default(now())
                    ->label($isArabic ? 'تاريخ الفحص' : 'Inspected at'),
                Forms\Components\Textarea::make('notes')
                    ->columnSpanFull()
                    ->label($isArabic ? 'ملاحظات' : 'Notes'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('workOrder.number')
                    ->label($isArabic ? 'أمر العمل' : 'Work order'),
                Tables\Columns\TextColumn::make('result')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'pass' ? 'success' : 'danger')
                    ->label($isArabic ? 'النتيجة' : 'Result'),
                Tables\Columns\TextColumn::make('inspected_qty')
                    ->numeric()
                    ->label($isArabic ? 'مفحوص' : 'Inspected'),
                Tables\Columns\TextColumn::make('inspected_at')
                    ->dateTime()
                    ->label($isArabic ? 'التاريخ' : 'When'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQualityInspections::route('/'),
            'create' => Pages\CreateQualityInspection::route('/create'),
            'edit' => Pages\EditQualityInspection::route('/{record}/edit'),
        ];
    }
}
