<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryStaffPanel;
use App\Filament\Resources\TenantUserResource\Pages;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class TenantUserResource extends Resource
{
    use AccessesFactoryStaffPanel;

    protected static bool $shouldSkipAuthorization = true;

    protected static ?string $model = User::class;

    protected static function getStaffPermission(): string
    {
        return 'manage users';
    }

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'الموظفون' : 'Employees';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'موظف' : 'Employee';
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'الموظفون' : 'Employees';
    }

    public static function getNavigationGroup(): ?string
    {
        return app()->getLocale() === 'ar' ? 'الموظفون والصلاحيات' : 'Staff & permissions';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', auth()->user()->tenant_id)
            ->where('is_super_admin', false);
    }

    public static function form(Form $form): Form
    {
        $isAr = app()->getLocale() === 'ar';
        $tenantId = auth()->user()->tenant_id;

        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label($isAr ? 'الاسم' : 'Name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('email')
                    ->label($isAr ? 'البريد' : 'Email')
                    ->email()
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->maxLength(255),
                Forms\Components\TextInput::make('password')
                    ->label($isAr ? 'كلمة المرور' : 'Password')
                    ->password()
                    ->revealable()
                    ->required(fn (string $operation) => $operation === 'create')
                    ->dehydrated(fn (?string $state) => filled($state))
                    ->dehydrateStateUsing(fn (?string $state) => filled($state) ? Hash::make($state) : null)
                    ->maxLength(255),
                Forms\Components\Select::make('role_id')
                    ->label($isAr ? 'المسمى الوظيفي' : 'Job title')
                    ->options(
                        fn () => Role::query()
                            ->where('tenant_id', $tenantId)
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->required()
                    ->native(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        $isAr = app()->getLocale() === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label($isAr ? 'الاسم' : 'Name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('email')
                    ->label($isAr ? 'البريد' : 'Email')
                    ->searchable(),
                Tables\Columns\TextColumn::make('roles.name')
                    ->label($isAr ? 'المسمى' : 'Role')
                    ->badge(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn (User $record) => $record->id !== auth()->id()),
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
            'index' => Pages\ListTenantUsers::route('/'),
            'create' => Pages\CreateTenantUser::route('/create'),
            'edit' => Pages\EditTenantUser::route('/{record}/edit'),
        ];
    }

    public static function canEdit(Model $record): bool
    {
        return parent::canEdit($record)
            && $record->tenant_id === auth()->user()->tenant_id;
    }

    public static function canDelete(Model $record): bool
    {
        return parent::canDelete($record)
            && $record->id !== auth()->id();
    }
}
