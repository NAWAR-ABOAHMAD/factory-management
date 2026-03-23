<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesSystemAdminPanel;
use App\Filament\Resources\TenantResource\Pages;
use App\Models\Tenant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class TenantResource extends Resource
{
    use AccessesSystemAdminPanel;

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
                    ->maxLength(255)
                    ->unique(ignoreRecord: true)
                    ->helperText($isArabic ? 'اختياري — مثال: example.com' : 'Optional — e.g. example.com'),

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

                Forms\Components\Section::make($isArabic ? 'حساب صاحب المصنع (لوحة /factory)' : 'Factory owner account (/factory)')
                    ->description($isArabic ? 'يُنشأ مستخدم مرتبط بهذا المصنع ويمكنه تسجيل الدخول من صفحة تسجيل الدخول العامة ثم يُوجَّه إلى لوحة المصنع.' : 'Creates the first user for this tenant. They sign in via the app login page and are redirected to the factory panel.')
                    ->schema([
                        Forms\Components\TextInput::make('owner_name')
                            ->label($isArabic ? 'اسم صاحب المصنع' : 'Owner name')
                            ->maxLength(255)
                            ->required(),
                        Forms\Components\TextInput::make('owner_email')
                            ->label($isArabic ? 'البريد الإلكتروني' : 'Email')
                            ->email()
                            ->required()
                            ->unique('users', 'email')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('owner_password')
                            ->label($isArabic ? 'كلمة المرور' : 'Password')
                            ->password()
                            ->revealable()
                            ->required()
                            ->minLength(8)
                            ->rules(['confirmed']),
                        Forms\Components\TextInput::make('owner_password_confirmation')
                            ->label($isArabic ? 'تأكيد كلمة المرور' : 'Confirm password')
                            ->password()
                            ->revealable()
                            ->required(),
                    ])
                    ->columns(2)
                    ->visible(fn (?Model $record): bool => $record === null || ! $record->exists),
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
                Tables\Actions\Action::make('open_public_site')
                    ->label($isArabic ? 'معاينة الموقع (/t/…)' : 'Preview site (/t/…)')
                    ->tooltip($isArabic ? 'على 127.0.0.1 استخدم هذا الرابط. الصيغة: /t/الدومين-الفرعي أو /t/المعرّف' : 'On 127.0.0.1 use this. Format: /t/subdomain or /t/id')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Tenant $record): string => $record->visitorPreviewUrl())
                    ->openUrlInNewTab(),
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
