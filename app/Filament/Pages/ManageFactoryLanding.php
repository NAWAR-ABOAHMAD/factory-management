<?php

namespace App\Filament\Pages;

use App\Models\HomePageSettings;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ManageFactoryLanding extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-home';

    protected static string $view = 'filament.pages.manage-factory-landing';

    public ?array $data = [];

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user
            && $user->tenant_id
            && ! $user->isSuperAdmin()
            && $user->can('manage settings');
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'صفحة الهبوط' : 'Landing page';
    }

    public static function getNavigationGroup(): ?string
    {
        return app()->getLocale() === 'ar' ? 'الإعدادات' : 'Settings';
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public function mount(): void
    {
        $settings = HomePageSettings::query()
            ->where('tenant_id', auth()->user()->tenant_id)
            ->first();

        $this->form->fill($settings?->toArray() ?? [
            'hero_title' => '',
            'hero_subtitle' => '',
            'hero_description' => '',
            'primary_color' => '#4F46E5',
            'secondary_color' => '#10B981',
            'hero_background_color' => '#4F46E5',
            'hero_text_color' => '#FFFFFF',
            'show_features' => true,
            'show_stats' => true,
            'show_about' => true,
        ]);
    }

    public function form(Form $form): Form
    {
        $isArabic = app()->getLocale() === 'ar';

        return $form
            ->schema([
                Forms\Components\Section::make($isArabic ? 'قسم البطل' : 'Hero')
                    ->schema([
                        Forms\Components\TextInput::make('hero_title')->label($isArabic ? 'العنوان' : 'Title')->maxLength(255),
                        Forms\Components\TextInput::make('hero_subtitle')->label($isArabic ? 'العنوان الفرعي' : 'Subtitle')->maxLength(255),
                        Forms\Components\Textarea::make('hero_description')->label($isArabic ? 'الوصف' : 'Description')->rows(3),
                        Forms\Components\FileUpload::make('hero_logo')->label($isArabic ? 'الشعار' : 'Logo')->image()->directory('homepage/logos')->maxSize(2048),
                        Forms\Components\ColorPicker::make('hero_background_color')->label($isArabic ? 'لون الخلفية' : 'Background')->default('#4F46E5'),
                        Forms\Components\ColorPicker::make('hero_text_color')->label($isArabic ? 'لون النص' : 'Text')->default('#FFFFFF'),
                    ])->columns(2),
                Forms\Components\Section::make($isArabic ? 'الألوان' : 'Colors')
                    ->schema([
                        Forms\Components\ColorPicker::make('primary_color')->label($isArabic ? 'أساسي' : 'Primary')->default('#4F46E5'),
                        Forms\Components\ColorPicker::make('secondary_color')->label($isArabic ? 'ثانوي' : 'Secondary')->default('#10B981'),
                    ])->columns(2),
                Forms\Components\Section::make($isArabic ? 'من نحن' : 'About')
                    ->schema([
                        Forms\Components\Toggle::make('show_about')->label($isArabic ? 'إظهار القسم' : 'Show section')->default(true),
                        Forms\Components\TextInput::make('about_title')->label($isArabic ? 'العنوان' : 'Title'),
                        Forms\Components\Textarea::make('about_content')->label($isArabic ? 'المحتوى' : 'Content')->rows(4),
                        Forms\Components\FileUpload::make('about_image')->label($isArabic ? 'الصورة' : 'Image')->image()->directory('homepage/about')->maxSize(2048),
                    ])->columns(2),
                Forms\Components\Section::make($isArabic ? 'التذييل' : 'Footer')
                    ->schema([
                        Forms\Components\Textarea::make('footer_text')->label($isArabic ? 'النص' : 'Text')->rows(2),
                        Forms\Components\ColorPicker::make('footer_background_color')->default('#1F2937'),
                        Forms\Components\ColorPicker::make('footer_text_color')->default('#FFFFFF'),
                    ])->columns(3),
            ])
            ->statePath('data');
    }

    public function save(): void
    {
        $data = $this->form->getState();
        $data['tenant_id'] = auth()->user()->tenant_id;
        $data['show_features'] = $data['show_features'] ?? true;
        $data['show_stats'] = $data['show_stats'] ?? true;

        HomePageSettings::query()->updateOrCreate(
            ['tenant_id' => auth()->user()->tenant_id],
            $data
        );

        Notification::make()
            ->title(app()->getLocale() === 'ar' ? 'تم حفظ صفحة الهبوط' : 'Landing page saved')
            ->success()
            ->send();
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label(app()->getLocale() === 'ar' ? 'حفظ' : 'Save')
                ->submit('save'),
        ];
    }
}
