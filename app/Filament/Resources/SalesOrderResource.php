<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\SalesOrderResource\Pages;
use App\Models\Product;
use App\Models\SalesOrder;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class SalesOrderResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = SalesOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?int $navigationSort = 2;

    protected static function getFactoryViewPermission(): string
    {
        return 'view sales';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::sales();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'طلبات البيع' : 'Sales orders';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'طلب بيع' : 'Sales order';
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
                Forms\Components\Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label($isArabic ? 'العميل' : 'Customer'),
                Forms\Components\DatePicker::make('order_date')
                    ->required()
                    ->default(now())
                    ->label($isArabic ? 'تاريخ الطلب' : 'Order date'),
                Forms\Components\DatePicker::make('due_date')
                    ->label($isArabic ? 'تاريخ التسليم' : 'Due date'),
                Forms\Components\Textarea::make('notes')
                    ->columnSpanFull()
                    ->label($isArabic ? 'ملاحظات' : 'Notes'),
                Forms\Components\Repeater::make('items')
                    ->relationship()
                    ->schema([
                        Forms\Components\Select::make('product_id')
                            ->relationship('product', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                                $product = Product::query()->find($state);
                                if ($product) {
                                    $set('unit_price', $product->unit_price);
                                    $set('total', (float) $get('quantity') * (float) $product->unit_price);
                                }
                            })
                            ->label($isArabic ? 'المنتج' : 'Product'),
                        Forms\Components\TextInput::make('quantity')
                            ->numeric()
                            ->required()
                            ->default(1)
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'total',
                                (float) $get('quantity') * (float) $get('unit_price'),
                            ))
                            ->label($isArabic ? 'الكمية' : 'Qty'),
                        Forms\Components\TextInput::make('unit_price')
                            ->numeric()
                            ->required()
                            ->live()
                            ->afterStateUpdated(fn (Get $get, Set $set) => $set(
                                'total',
                                (float) $get('quantity') * (float) $get('unit_price'),
                            ))
                            ->label($isArabic ? 'سعر الوحدة' : 'Unit price'),
                        Forms\Components\TextInput::make('total')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->label($isArabic ? 'الإجمالي' : 'Total'),
                    ])
                    ->columns(4)
                    ->columnSpanFull()
                    ->label($isArabic ? 'البنود' : 'Lines'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('number')
                    ->searchable()
                    ->label($isArabic ? 'الرقم' : 'Number'),
                Tables\Columns\TextColumn::make('customer.name')
                    ->searchable()
                    ->label($isArabic ? 'العميل' : 'Customer'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'fulfilled' => 'success',
                        'confirmed', 'in_production' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->label($isArabic ? 'الحالة' : 'Status'),
                Tables\Columns\TextColumn::make('total')
                    ->money('SAR')
                    ->label($isArabic ? 'الإجمالي' : 'Total'),
                Tables\Columns\TextColumn::make('order_date')
                    ->date()
                    ->label($isArabic ? 'التاريخ' : 'Date'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSalesOrders::route('/'),
            'create' => Pages\CreateSalesOrder::route('/create'),
            'edit' => Pages\EditSalesOrder::route('/{record}/edit'),
        ];
    }
}
