<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\CustomerResource\Pages;
use App\Models\Customer;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = Customer::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?int $navigationSort = 1;

    protected static function getFactoryViewPermission(): string
    {
        return 'view customers';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::sales();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'العملاء' : 'Customers';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'عميل' : 'Customer';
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
                Forms\Components\TextInput::make('email')
                    ->email()
                    ->maxLength(255)
                    ->label($isArabic ? 'البريد' : 'Email'),
                Forms\Components\TextInput::make('phone')
                    ->tel()
                    ->maxLength(255)
                    ->label($isArabic ? 'الهاتف' : 'Phone'),
                Forms\Components\Textarea::make('address')
                    ->columnSpanFull()
                    ->label($isArabic ? 'العنوان' : 'Address'),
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
                Tables\Columns\TextColumn::make('email')
                    ->searchable()
                    ->label($isArabic ? 'البريد' : 'Email'),
                Tables\Columns\TextColumn::make('phone')
                    ->label($isArabic ? 'الهاتف' : 'Phone'),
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
            'index' => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit' => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
