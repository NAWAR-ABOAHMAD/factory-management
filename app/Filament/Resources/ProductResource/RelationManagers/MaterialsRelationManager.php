<?php

namespace App\Filament\Resources\ProductResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class MaterialsRelationManager extends RelationManager
{
    protected static string $relationship = 'materials';

    public static function getTitle(\Illuminate\Database\Eloquent\Model $ownerRecord, string $pageClass): string
    {
        return app()->getLocale() === 'ar' ? 'قائمة المواد (BOM)' : 'Bill of materials';
    }

    public function form(Form $form): Form
    {
        $isArabic = app()->getLocale() === 'ar';

        return $form
            ->schema([
                Forms\Components\Select::make('raw_material_id')
                    ->relationship('rawMaterial', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->label($isArabic ? 'المادة الخام' : 'Raw material'),
                Forms\Components\TextInput::make('quantity_required')
                    ->numeric()
                    ->required()
                    ->minValue(0.01)
                    ->label($isArabic ? 'الكمية المطلوبة لكل وحدة' : 'Qty per unit'),
            ]);
    }

    public function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->recordTitleAttribute('id')
            ->columns([
                Tables\Columns\TextColumn::make('rawMaterial.name')
                    ->label($isArabic ? 'المادة' : 'Material'),
                Tables\Columns\TextColumn::make('quantity_required')
                    ->numeric()
                    ->label($isArabic ? 'الكمية/وحدة' : 'Qty / unit'),
                Tables\Columns\TextColumn::make('rawMaterial.quantity_available')
                    ->numeric()
                    ->label($isArabic ? 'المتاح' : 'On hand'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}
