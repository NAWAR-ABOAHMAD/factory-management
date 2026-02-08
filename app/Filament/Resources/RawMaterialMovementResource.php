<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RawMaterialMovementResource\Pages;
use App\Filament\Resources\RawMaterialMovementResource\RelationManagers;
use App\Models\RawMaterialMovement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RawMaterialMovementResource extends Resource
{
    protected static ?string $model = RawMaterialMovement::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    
    public static function getNavigationLabel(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? 'حركات المواد الخام' : 'Raw Material Movements';
    }
    
    public static function getModelLabel(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? 'حركة مادة خام' : 'Raw Material Movement';
    }
    
    public static function getPluralModelLabel(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? 'حركات المواد الخام' : 'Raw Material Movements';
    }

    public static function form(Form $form): Form
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $form
            ->schema([
                Forms\Components\Select::make('raw_material_id')
                    ->label($isArabic ? 'المادة الخام' : 'Raw Material')
                    ->relationship('rawMaterial', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),
                
                Forms\Components\Select::make('movement_type')
                    ->label($isArabic ? 'نوع الحركة' : 'Movement Type')
                    ->options([
                        'in' => $isArabic ? 'دخول' : 'In',
                        'out' => $isArabic ? 'خروج' : 'Out',
                    ])
                    ->required()
                    ->default('in'),
                
                Forms\Components\TextInput::make('amount')
                    ->label($isArabic ? 'الكمية' : 'Amount')
                    ->required()
                    ->numeric()
                    ->minValue(0.01)
                    ->step(0.01),
                
                Forms\Components\TextInput::make('station')
                    ->label($isArabic ? 'المحطة' : 'Station')
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('batch_number')
                    ->label($isArabic ? 'رقم الدفعة' : 'Batch Number')
                    ->maxLength(255),
                
                Forms\Components\DatePicker::make('date')
                    ->label($isArabic ? 'التاريخ' : 'Date')
                    ->required()
                    ->default(now()),
            ]);
    }

    public static function table(Table $table): Table
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('rawMaterial.name')
                    ->label($isArabic ? 'المادة الخام' : 'Raw Material')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('movement_type')
                    ->label($isArabic ? 'نوع الحركة' : 'Movement Type')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'in' => 'success',
                        'out' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => $state === 'in' 
                        ? ($isArabic ? 'دخول' : 'In')
                        : ($isArabic ? 'خروج' : 'Out')),
                
                Tables\Columns\TextColumn::make('amount')
                    ->label($isArabic ? 'الكمية' : 'Amount')
                    ->numeric(decimalPlaces: 2)
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('station')
                    ->label($isArabic ? 'المحطة' : 'Station')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('batch_number')
                    ->label($isArabic ? 'رقم الدفعة' : 'Batch Number')
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('date')
                    ->label($isArabic ? 'التاريخ' : 'Date')
                    ->date()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('movement_type')
                    ->label($isArabic ? 'نوع الحركة' : 'Movement Type')
                    ->options([
                        'in' => $isArabic ? 'دخول' : 'In',
                        'out' => $isArabic ? 'خروج' : 'Out',
                    ]),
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
            'index' => Pages\ListRawMaterialMovements::route('/'),
            'create' => Pages\CreateRawMaterialMovement::route('/create'),
            'edit' => Pages\EditRawMaterialMovement::route('/{record}/edit'),
        ];
    }
}
