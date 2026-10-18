<?php

namespace App\Filament\Resources;

use App\Exceptions\ManufacturingException;
use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\RawMaterialOrderResource\Pages;
use App\Models\RawMaterial;
use App\Models\RawMaterialOrder;
use App\Services\ManufacturingService;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RawMaterialOrderResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = RawMaterialOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?int $navigationSort = 2;

    protected static function getFactoryViewPermission(): string
    {
        return 'view orders';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::purchasing();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'أوامر الشراء' : 'Purchase orders';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'أمر شراء' : 'Purchase order';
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
                Forms\Components\Select::make('supplier_id')
                    ->relationship('supplier', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label($isArabic ? 'المورد' : 'Supplier'),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => $isArabic ? 'قيد الانتظار' : 'Pending',
                        'approved' => $isArabic ? 'موافق عليه' : 'Approved',
                        'received' => $isArabic ? 'مستلم' : 'Received',
                        'cancelled' => $isArabic ? 'ملغي' : 'Cancelled',
                    ])
                    ->required()
                    ->default('pending')
                    ->disabled()
                    ->dehydrated()
                    ->label($isArabic ? 'الحالة' : 'Status'),
                Forms\Components\DatePicker::make('order_date')
                    ->required()
                    ->default(now())
                    ->label($isArabic ? 'تاريخ الطلب' : 'Order date'),
                Forms\Components\DatePicker::make('expected_delivery_date')
                    ->label($isArabic ? 'تاريخ التسليم المتوقع' : 'Expected delivery'),
                Forms\Components\Repeater::make('items')
                    ->relationship()
                    ->schema([
                        Forms\Components\Select::make('raw_material_id')
                            ->relationship('rawMaterial', 'name')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->live()
                            ->afterStateUpdated(function ($state, Set $set, Get $get): void {
                                $material = RawMaterial::query()->find($state);
                                if ($material) {
                                    $set('unit_price', $material->unit_cost);
                                    $set('total', (float) $get('quantity') * (float) $material->unit_cost);
                                }
                            })
                            ->label($isArabic ? 'المادة' : 'Material'),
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
            ->columns([
                Tables\Columns\TextColumn::make('supplier.name')
                    ->searchable()
                    ->label($isArabic ? 'المورد' : 'Supplier'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'received' => 'success',
                        'approved' => 'info',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->label($isArabic ? 'الحالة' : 'Status'),
                Tables\Columns\TextColumn::make('total')
                    ->money('SAR')
                    ->label($isArabic ? 'الإجمالي' : 'Total'),
                Tables\Columns\TextColumn::make('order_date')
                    ->date()
                    ->label($isArabic ? 'تاريخ الطلب' : 'Order date'),
            ])
            ->actions([
                Tables\Actions\Action::make('receive')
                    ->label($isArabic ? 'استلام' : 'Receive')
                    ->color('success')
                    ->visible(fn (RawMaterialOrder $record) => $record->status !== 'received' && $record->status !== 'cancelled')
                    ->requiresConfirmation()
                    ->action(function (RawMaterialOrder $record): void {
                        try {
                            app(ManufacturingService::class)->receivePurchaseOrder($record);
                            Notification::make()
                                ->title($isArabic ? 'تم استلام المواد وإضافة المخزون.' : 'Materials received into stock.')
                                ->success()
                                ->send();
                        } catch (ManufacturingException $e) {
                            Notification::make()->title($e->getMessage())->danger()->send();
                        }
                    }),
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
            'index' => Pages\ListRawMaterialOrders::route('/'),
            'create' => Pages\CreateRawMaterialOrder::route('/create'),
            'edit' => Pages\EditRawMaterialOrder::route('/{record}/edit'),
        ];
    }
}
