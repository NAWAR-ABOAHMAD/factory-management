<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TenantResource\Pages;
use App\Filament\Resources\TenantResource\RelationManagers;
use App\Models\Tenant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TenantResource extends Resource
{
    protected static ?string $model = Tenant::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    
    public static function getNavigationLabel(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? 'المستأجرون' : 'Tenants';
    }
    
    public static function getModelLabel(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? 'مستأجر' : 'Tenant';
    }
    
    public static function getNavigationGroup(): ?string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? 'الإعدادات' : 'Settings';
    }

    public static function form(Form $form): Form
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label($isArabic ? 'الاسم' : 'Name')
                    ->required()
                    ->maxLength(255),
                
                Forms\Components\TextInput::make('domain')
                    ->label($isArabic ? 'الدومين' : 'Domain')
                    ->required()
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText($isArabic ? 'مثال: example.com' : 'Example: example.com'),
                
                Forms\Components\TextInput::make('subdomain')
                    ->label($isArabic ? 'الدومين الفرعي' : 'Subdomain')
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText($isArabic ? 'مثال: factory1' : 'Example: factory1'),
                
                Forms\Components\Toggle::make('is_active')
                    ->label($isArabic ? 'نشط' : 'Active')
                    ->default(true),
                
                Forms\Components\KeyValue::make('settings')
                    ->label($isArabic ? 'الإعدادات' : 'Settings')
                    ->keyLabel($isArabic ? 'المفتاح' : 'Key')
                    ->valueLabel($isArabic ? 'القيمة' : 'Value'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label($isArabic ? 'الاسم' : 'Name')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('domain')
                    ->label($isArabic ? 'الدومين' : 'Domain')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('subdomain')
                    ->label($isArabic ? 'الدومين الفرعي' : 'Subdomain')
                    ->searchable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label($isArabic ? 'نشط' : 'Active')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label($isArabic ? 'تاريخ الإنشاء' : 'Created At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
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

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTenants::route('/'),
            'create' => Pages\CreateTenant::route('/create'),
            'edit' => Pages\EditTenant::route('/{record}/edit'),
        ];
    }
}
