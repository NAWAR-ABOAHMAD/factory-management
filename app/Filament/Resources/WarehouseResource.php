<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\WarehouseResource\Pages;
use App\Models\Warehouse;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WarehouseResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = Warehouse::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?int $navigationSort = 3;

    protected static function getFactoryViewPermission(): string
    {
        return 'view warehouses';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::inventory();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'المستودعات' : 'Warehouses';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'مستودع' : 'Warehouse';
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
                Forms\Components\Toggle::make('is_default')
                    ->label($isArabic ? 'المستودع الافتراضي' : 'Default warehouse'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label($isArabic ? 'الاسم' : 'Name'),
                Tables\Columns\TextColumn::make('code')
                    ->label($isArabic ? 'الرمز' : 'Code'),
                Tables\Columns\IconColumn::make('is_default')
                    ->boolean()
                    ->label($isArabic ? 'افتراضي' : 'Default'),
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
            'index' => Pages\ListWarehouses::route('/'),
            'create' => Pages\CreateWarehouse::route('/create'),
            'edit' => Pages\EditWarehouse::route('/{record}/edit'),
        ];
    }
}
