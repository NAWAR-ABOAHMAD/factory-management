<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\WorkCenterResource\Pages;
use App\Models\WorkCenter;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WorkCenterResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = WorkCenter::class;

    protected static ?string $navigationIcon = 'heroicon-o-cpu-chip';

    protected static ?int $navigationSort = 1;

    protected static function getFactoryViewPermission(): string
    {
        return 'view work centers';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::mes();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'مراكز العمل' : 'Work centers';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'مركز عمل' : 'Work center';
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
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label($isArabic ? 'الاسم' : 'Name'),
                Forms\Components\TextInput::make('code')
                    ->maxLength(50)
                    ->label($isArabic ? 'الرمز' : 'Code'),
                Forms\Components\Select::make('type')
                    ->required()
                    ->options([
                        'assembly' => $isArabic ? 'تجميع' : 'Assembly',
                        'finishing' => $isArabic ? 'تشطيب' : 'Finishing',
                        'packaging' => $isArabic ? 'تغليف' : 'Packaging',
                        'quality' => $isArabic ? 'جودة' : 'Quality',
                        'other' => $isArabic ? 'أخرى' : 'Other',
                    ])
                    ->label($isArabic ? 'النوع' : 'Type'),
                Forms\Components\TextInput::make('sort_order')
                    ->numeric()
                    ->default(0)
                    ->label($isArabic ? 'ترتيب المحطة' : 'Sequence'),
                Forms\Components\Toggle::make('is_active')
                    ->default(true)
                    ->label($isArabic ? 'نشط' : 'Active'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->defaultSort('sort_order')
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label($isArabic ? 'الترتيب' : 'Seq'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label($isArabic ? 'الاسم' : 'Name'),
                Tables\Columns\TextColumn::make('code')
                    ->label($isArabic ? 'الرمز' : 'Code'),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->label($isArabic ? 'النوع' : 'Type'),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean()
                    ->label($isArabic ? 'نشط' : 'Active'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWorkCenters::route('/'),
            'create' => Pages\CreateWorkCenter::route('/create'),
            'edit' => Pages\EditWorkCenter::route('/{record}/edit'),
        ];
    }
}
