<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryStaffPanel;
use App\Filament\Resources\TenantRoleResource\Pages;
use App\Support\FactoryRoles;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class TenantRoleResource extends Resource
{
    use AccessesFactoryStaffPanel;

    protected static ?string $model = Role::class;

    protected static function getStaffPermission(): string
    {
        return 'manage roles';
    }

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'المسميات الوظيفية' : 'Job titles';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'مسمى وظيفي' : 'Job title';
    }

    public static function getPluralModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'المسميات الوظيفية' : 'Job titles';
    }

    public static function getNavigationGroup(): ?string
    {
        return app()->getLocale() === 'ar' ? 'الموظفون والصلاحيات' : 'Staff & permissions';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where('tenant_id', auth()->user()->tenant_id);
    }

    public static function form(Form $form): Form
    {
        $isAr = app()->getLocale() === 'ar';

        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->label($isAr ? 'اسم المسمى الوظيفي' : 'Job title name')
                    ->required()
                    ->maxLength(255)
                    ->disabled(fn (?Model $record) => $record && $record->name === FactoryRoles::OWNER)
                    ->dehydrated(fn (?Model $record) => ! $record || $record->name !== FactoryRoles::OWNER),
                Forms\Components\CheckboxList::make('permissions')
                    ->label($isAr ? 'الصلاحيات' : 'Permissions')
                    ->relationship('permissions', 'name')
                    ->options(
                        Permission::query()
                            ->orderBy('name')
                            ->pluck('name', 'id')
                    )
                    ->columns(2)
                    ->gridDirection('row')
                    ->searchable()
                    ->bulkToggleable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        $isAr = app()->getLocale() === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label($isAr ? 'المسمى' : 'Title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('permissions_count')
                    ->counts('permissions')
                    ->label($isAr ? 'عدد الصلاحيات' : 'Permissions'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()
                    ->visible(fn (Role $record) => $record->name !== FactoryRoles::OWNER),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->action(function (Collection $records) {
                            $records->each(function (Role $record) {
                                if ($record->name !== FactoryRoles::OWNER) {
                                    $record->delete();
                                }
                            });
                        }),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTenantRoles::route('/'),
            'create' => Pages\CreateTenantRole::route('/create'),
            'edit' => Pages\EditTenantRole::route('/{record}/edit'),
        ];
    }

    public static function canDelete(Model $record): bool
    {
        return static::canAccess() && $record->name !== FactoryRoles::OWNER;
    }
}
