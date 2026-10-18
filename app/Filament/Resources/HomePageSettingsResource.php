<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesSystemAdminPanel;
use App\Filament\Resources\HomePageSettingsResource\Pages;
use App\Models\HomePageSettings;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class HomePageSettingsResource extends Resource
{
    use AccessesSystemAdminPanel;

    protected static ?string $model = HomePageSettings::class;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static ?string $navigationLabel = null;

    public static function getNavigationLabel(): string
    {
        $locale = app()->getLocale();

        return $locale === 'ar' ? 'صفحة هبوط المصنع' : 'Factory landing page';
    }

    public static function getModelLabel(): string
    {
        $locale = app()->getLocale();

        return $locale === 'ar' ? 'صفحة هبوط المصنع' : 'Factory landing page';
    }

    public static function form(Form $form): Form
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $form
            ->schema([
                Forms\Components\Select::make('tenant_id')
                    ->label($isArabic ? 'المصنع' : 'Factory')
                    ->helperText($isArabic
                        ? 'تظهر على /t/{المفتاح} وعلى الدومين المخصص للمصنع. صفحة المنصّة على localhost تبقى ثابتة في الكود.'
                        : 'Shown at /t/{key} and on the factory custom domain. The platform homepage on localhost stays static in code.')
                    ->relationship('tenant', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Section::make($isArabic ? 'قسم البطل (Hero Section)' : 'Hero Section')
                    ->schema([
                        Forms\Components\TextInput::make('hero_title')
                            ->label($isArabic ? 'العنوان الرئيسي' : 'Main Title')
                            ->maxLength(255)
                            ->default($isArabic ? 'مرحباً بك في نظام إدارة المصانع' : 'Welcome to Factory Management'),

                        Forms\Components\TextInput::make('hero_subtitle')
                            ->label($isArabic ? 'العنوان الفرعي' : 'Subtitle')
                            ->maxLength(255)
                            ->default($isArabic ? 'أدر مصنعك بكفاءة' : 'Manage your factory efficiently'),

                        Forms\Components\Textarea::make('hero_description')
                            ->label($isArabic ? 'الوصف' : 'Description')
                            ->rows(3)
                            ->default($isArabic ? 'بسط عملياتك مع نظام إدارة المصانع الشامل' : 'Streamline your operations with our comprehensive factory management system'),

                        Forms\Components\FileUpload::make('hero_logo')
                            ->label($isArabic ? 'الشعار' : 'Logo')
                            ->image()
                            ->directory('homepage/logos')
                            ->imageEditor()
                            ->maxSize(2048),

                        Forms\Components\ColorPicker::make('hero_background_color')
                            ->label($isArabic ? 'لون الخلفية' : 'Background Color')
                            ->default('#4F46E5'),

                        Forms\Components\ColorPicker::make('hero_text_color')
                            ->label($isArabic ? 'لون النص' : 'Text Color')
                            ->default('#FFFFFF'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make($isArabic ? 'الألوان العامة' : 'General Colors')
                    ->schema([
                        Forms\Components\ColorPicker::make('primary_color')
                            ->label($isArabic ? 'اللون الأساسي' : 'Primary Color')
                            ->default('#4F46E5'),

                        Forms\Components\ColorPicker::make('secondary_color')
                            ->label($isArabic ? 'اللون الثانوي' : 'Secondary Color')
                            ->default('#10B981'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make($isArabic ? 'المميزات (Features)' : 'Features')
                    ->schema([
                        Forms\Components\Toggle::make('show_features')
                            ->label($isArabic ? 'إظهار قسم المميزات' : 'Show Features Section')
                            ->default(true),

                        Forms\Components\Repeater::make('features')
                            ->label($isArabic ? 'المميزات' : 'Features')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label($isArabic ? 'العنوان' : 'Title')
                                    ->required(),

                                Forms\Components\Textarea::make('description')
                                    ->label($isArabic ? 'الوصف' : 'Description')
                                    ->rows(2),

                                Forms\Components\TextInput::make('icon')
                                    ->label($isArabic ? 'الأيقونة (Emoji)' : 'Icon (Emoji)')
                                    ->default('📦')
                                    ->maxLength(10),

                                Forms\Components\ColorPicker::make('icon_color')
                                    ->label($isArabic ? 'لون الأيقونة' : 'Icon Color')
                                    ->default('#4F46E5'),
                            ])
                            ->defaultItems(4)
                            ->itemLabel(fn (array $state): ?string => $state['title'] ?? null)
                            ->collapsible()
                            ->columns(2),
                    ]),

                Forms\Components\Section::make($isArabic ? 'قسم الإحصائيات' : 'Stats Section')
                    ->schema([
                        Forms\Components\Toggle::make('show_stats')
                            ->label($isArabic ? 'إظهار قسم الإحصائيات' : 'Show Stats Section')
                            ->default(true),

                        Forms\Components\Repeater::make('stats')
                            ->label($isArabic ? 'الإحصائيات' : 'Stats')
                            ->schema([
                                Forms\Components\TextInput::make('value')
                                    ->label($isArabic ? 'القيمة' : 'Value')
                                    ->required()
                                    ->default('100%'),

                                Forms\Components\TextInput::make('label')
                                    ->label($isArabic ? 'التسمية' : 'Label')
                                    ->required(),

                                Forms\Components\ColorPicker::make('color')
                                    ->label($isArabic ? 'اللون' : 'Color')
                                    ->default('#4F46E5'),
                            ])
                            ->defaultItems(3)
                            ->itemLabel(fn (array $state): ?string => $state['label'] ?? null)
                            ->collapsible()
                            ->columns(3),
                    ]),

                Forms\Components\Section::make($isArabic ? 'قسم من نحن' : 'About Section')
                    ->schema([
                        Forms\Components\Toggle::make('show_about')
                            ->label($isArabic ? 'إظهار قسم من نحن' : 'Show About Section')
                            ->default(true),

                        Forms\Components\TextInput::make('about_title')
                            ->label($isArabic ? 'العنوان' : 'Title'),

                        Forms\Components\Textarea::make('about_content')
                            ->label($isArabic ? 'المحتوى' : 'Content')
                            ->rows(4),

                        Forms\Components\FileUpload::make('about_image')
                            ->label($isArabic ? 'الصورة' : 'Image')
                            ->image()
                            ->directory('homepage/about')
                            ->imageEditor()
                            ->maxSize(2048),
                    ])
                    ->columns(2),

                Forms\Components\Section::make($isArabic ? 'التذييل (Footer)' : 'Footer')
                    ->schema([
                        Forms\Components\Textarea::make('footer_text')
                            ->label($isArabic ? 'نص التذييل' : 'Footer Text')
                            ->rows(2),

                        Forms\Components\ColorPicker::make('footer_background_color')
                            ->label($isArabic ? 'لون خلفية التذييل' : 'Footer Background Color')
                            ->default('#1F2937'),

                        Forms\Components\ColorPicker::make('footer_text_color')
                            ->label($isArabic ? 'لون نص التذييل' : 'Footer Text Color')
                            ->default('#FFFFFF'),
                    ])
                    ->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tenant.name')
                    ->label($isArabic ? 'المصنع' : 'Factory')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('hero_title')
                    ->label($isArabic ? 'العنوان الرئيسي' : 'Hero Title')
                    ->searchable()
                    ->limit(50),

                Tables\Columns\IconColumn::make('show_features')
                    ->label($isArabic ? 'إظهار المميزات' : 'Show Features')
                    ->boolean(),

                Tables\Columns\IconColumn::make('show_stats')
                    ->label($isArabic ? 'إظهار الإحصائيات' : 'Show Stats')
                    ->boolean(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label($isArabic ? 'آخر تحديث' : 'Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\ViewAction::make(),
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

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->whereNotNull('tenant_id');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHomePageSettings::route('/'),
            'create' => Pages\CreateHomePageSettings::route('/create'),
            'edit' => Pages\EditHomePageSettings::route('/{record}/edit'),
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return true;
    }

    public static function getNavigationGroup(): ?string
    {
        $locale = app()->getLocale();

        return $locale === 'ar' ? 'الإعدادات' : 'Settings';
    }

    public static function getNavigationSort(): ?int
    {
        return 100;
    }
}
