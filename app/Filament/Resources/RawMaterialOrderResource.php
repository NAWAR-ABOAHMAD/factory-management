<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Resources\RawMaterialOrderResource\Pages;
use App\Models\RawMaterialOrder;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RawMaterialOrderResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;

    protected static ?string $model = RawMaterialOrder::class;

    protected static function getFactoryViewPermission(): string
    {
        return 'view orders';
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('supplier_id')
                    ->relationship('supplier', 'name')
                    ->required()
                    ->label('المورد'),
                Forms\Components\Select::make('status')
                    ->options([
                        'pending' => 'قيد الانتظار',
                        'approved' => 'موافق عليه',
                        'received' => 'مستلم',
                        'cancelled' => 'ملغي',
                    ])
                    ->required()
                    ->label('الحالة'),
                Forms\Components\DatePicker::make('order_date')
                    ->required()
                    ->label('تاريخ الطلب'),
                Forms\Components\DatePicker::make('expected_delivery_date')
                    ->label('تاريخ التسليم المتوقع'),
                Forms\Components\TextInput::make('total')
                    ->numeric()
                    ->default(0)
                    ->label('الإجمالي'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('supplier.name')
                    ->searchable()
                    ->label('المورد'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'received' => 'success',
                        'approved' => 'info',
                        'pending' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->label('الحالة'),
                Tables\Columns\TextColumn::make('total')
                    ->money('SAR')
                    ->label('الإجمالي'),
                Tables\Columns\TextColumn::make('order_date')
                    ->date()
                    ->label('تاريخ الطلب'),
            ])
            ->filters([
                //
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
            //
        ];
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
