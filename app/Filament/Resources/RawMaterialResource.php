<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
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

    protected static ?string $model = RawMaterial::class;

    protected static function getFactoryViewPermission(): string
    {
        return 'view raw materials';
    }

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('الاسم'),
                Forms\Components\TextInput::make('quantity_available')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label('الكمية المتاحة'),
                Forms\Components\TextInput::make('unit')
                    ->required()
                    ->maxLength(50)
                    ->label('الوحدة'),
                Forms\Components\TextInput::make('min_quantity')
                    ->required()
                    ->numeric()
                    ->default(0)
                    ->label('الحد الأدنى'),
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
