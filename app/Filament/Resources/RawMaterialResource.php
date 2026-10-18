<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\RawMaterialResource\Pages;
use App\Models\RawMaterial;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class RawMaterialResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = RawMaterial::class;

    protected static function getFactoryViewPermission(): string
    {
        return 'view raw materials';
    }

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static ?int $navigationSort = 2;

    public static function getNavigationGroup(): ?string
    {
        return \App\Support\FactoryNav::inventory();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'المواد الخام' : 'Raw materials';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'مادة خام' : 'Raw material';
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
                Forms\Components\TextInput::make('quantity_available')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label($isArabic ? 'الكمية المتاحة' : 'Qty available'),
                Forms\Components\TextInput::make('unit')
                    ->required()
                    ->maxLength(50)
                    ->label($isArabic ? 'الوحدة' : 'Unit'),
                Forms\Components\TextInput::make('min_quantity')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label($isArabic ? 'الحد الأدنى' : 'Min qty'),
                Forms\Components\TextInput::make('unit_cost')
                    ->numeric()
                    ->default(0)
                    ->label($isArabic ? 'تكلفة الوحدة' : 'Unit cost'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->label('الاسم'),
                Tables\Columns\TextColumn::make('quantity_available')
                    ->numeric()
                    ->label('الكمية المتاحة'),
                Tables\Columns\TextColumn::make('unit')
                    ->label('الوحدة'),
                Tables\Columns\TextColumn::make('min_quantity')
                    ->numeric()
                    ->label('الحد الأدنى'),
                Tables\Columns\TextColumn::make('unit_cost')
                    ->money('SAR')
                    ->label('التكلفة'),
                Tables\Columns\IconColumn::make('isLowStock')
                    ->boolean()
                    ->label('مخزون منخفض')
                    ->getStateUsing(fn ($record) => $record->isLowStock()),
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
            'index' => Pages\ListRawMaterials::route('/'),
            'create' => Pages\CreateRawMaterial::route('/create'),
            'edit' => Pages\EditRawMaterial::route('/{record}/edit'),
        ];
    }
}
