<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RegistrationCodeResource\Pages;
use App\Models\RegistrationCode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class RegistrationCodeResource extends Resource
{
    protected static ?string $model = RegistrationCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-key';
    
    protected static ?string $navigationLabel = null;
    
    public static function getNavigationLabel(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? 'رموز التسجيل' : 'Registration Codes';
    }
    
    public static function getModelLabel(): string
    {
        $locale = app()->getLocale();
        return $locale === 'ar' ? 'رمز التسجيل' : 'Registration Code';
    }

    public static function form(Form $form): Form
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $form
            ->schema([
                Forms\Components\TextInput::make('code')
                    ->label($isArabic ? 'الرمز' : 'Code')
                    ->required()
                    ->maxLength(255)
                    ->default(fn () => RegistrationCode::generate())
                    ->unique(ignoreRecord: true)
                    ->helperText($isArabic ? 'سيتم إنشاء رمز تلقائياً إذا تركت الحقل فارغاً' : 'A code will be generated automatically if left empty'),
                
                Forms\Components\TextInput::make('name')
                    ->label($isArabic ? 'الاسم / الوصف' : 'Name / Description')
                    ->maxLength(255)
                    ->helperText($isArabic ? 'اسم المصنع أو وصف للرمز' : 'Factory name or code description'),
                
                Forms\Components\Toggle::make('is_active')
                    ->label($isArabic ? 'نشط' : 'Active')
                    ->default(true)
                    ->required(),
                
                Forms\Components\TextInput::make('max_uses')
                    ->label($isArabic ? 'الحد الأقصى للاستخدام' : 'Max Uses')
                    ->numeric()
                    ->helperText($isArabic ? 'عدد مرات الاستخدام المسموح (اتركه فارغاً لاستخدام غير محدود)' : 'Maximum number of uses (leave empty for unlimited)'),
                
                Forms\Components\DateTimePicker::make('expires_at')
                    ->label($isArabic ? 'تاريخ الانتهاء' : 'Expires At')
                    ->helperText($isArabic ? 'تاريخ انتهاء صلاحية الرمز (اتركه فارغاً لعدم انتهاء الصلاحية)' : 'Code expiration date (leave empty for no expiration)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label($isArabic ? 'الرمز' : 'Code')
                    ->searchable()
                    ->copyable()
                    ->copyMessage($isArabic ? 'تم نسخ الرمز' : 'Code copied')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('name')
                    ->label($isArabic ? 'الاسم' : 'Name')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\IconColumn::make('is_active')
                    ->label($isArabic ? 'نشط' : 'Active')
                    ->boolean()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('used_count')
                    ->label($isArabic ? 'مرات الاستخدام' : 'Used Count')
                    ->numeric()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('max_uses')
                    ->label($isArabic ? 'الحد الأقصى' : 'Max Uses')
                    ->numeric()
                    ->sortable()
                    ->formatStateUsing(fn ($state) => $state ?? ($isArabic ? 'غير محدود' : 'Unlimited')),
                
                Tables\Columns\TextColumn::make('expires_at')
                    ->label($isArabic ? 'تاريخ الانتهاء' : 'Expires At')
                    ->dateTime()
                    ->sortable()
                    ->color(fn ($record) => $record->expires_at && $record->expires_at->isPast() ? 'danger' : null),
                
                Tables\Columns\TextColumn::make('creator.name')
                    ->label($isArabic ? 'أنشأ بواسطة' : 'Created By')
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label($isArabic ? 'تاريخ الإنشاء' : 'Created At')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label($isArabic ? 'نشط' : 'Active'),
                
                Tables\Filters\Filter::make('expired')
                    ->label($isArabic ? 'منتهي الصلاحية' : 'Expired')
                    ->query(fn ($query) => $query->where('expires_at', '<', now())),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRegistrationCodes::route('/'),
            'create' => Pages\CreateRegistrationCode::route('/create'),
            'edit' => Pages\EditRegistrationCode::route('/{record}/edit'),
        ];
    }
}
