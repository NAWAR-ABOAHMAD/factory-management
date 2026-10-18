<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-cube';

    protected static ?int $navigationSort = 1;

    protected static function getFactoryViewPermission(): string
    {
        return 'view products';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::inventory();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'المنتجات' : 'Products';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'منتج' : 'Product';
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
                Forms\Components\TextInput::make('sku')
                    ->maxLength(50)
                    ->label('SKU'),
                Forms\Components\TextInput::make('quantity_on_hand')
                    ->numeric()
                    ->default(0)
                    ->label($isArabic ? 'المخزون الجاهز' : 'Qty on hand'),
                Forms\Components\TextInput::make('unit_price')
                    ->numeric()
                    ->default(0)
                    ->label($isArabic ? 'سعر البيع' : 'Unit price'),
                Forms\Components\TextInput::make('unit_cost')
                    ->numeric()
                    ->default(0)
                    ->label($isArabic ? 'تكلفة الوحدة' : 'Unit cost'),
                Forms\Components\Textarea::make('description')
                    ->label($isArabic ? 'الوصف' : 'Description')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sku')
                    ->searchable()
                    ->label('SKU'),
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label($isArabic ? 'الاسم' : 'Name'),
                Tables\Columns\TextColumn::make('quantity_on_hand')
                    ->numeric()
                    ->label($isArabic ? 'المخزون' : 'On hand'),
                Tables\Columns\TextColumn::make('unit_price')
                    ->money('SAR')
                    ->label($isArabic ? 'السعر' : 'Price'),
                Tables\Columns\TextColumn::make('materials_count')
                    ->counts('materials')
                    ->label($isArabic ? 'بنود BOM' : 'BOM lines'),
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

    public static function getRelations(): array
    {
        return [
            RelationManagers\MaterialsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
