<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesSystemAdminPanel;
use App\Filament\Resources\PageResource\Pages;
use App\Models\Page;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class PageResource extends Resource
{
    use AccessesSystemAdminPanel;

    protected static ?string $model = Page::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    public static function getNavigationLabel(): string
    {
        $locale = app()->getLocale();

        return $locale === 'ar' ? 'الصفحات' : 'Pages';
    }

    public static function getModelLabel(): string
    {
        $locale = app()->getLocale();

        return $locale === 'ar' ? 'صفحة' : 'Page';
    }

    public static function getNavigationGroup(): ?string
    {
        $locale = app()->getLocale();

        return $locale === 'ar' ? 'المحتوى' : 'Content';
    }

    public static function form(Form $form): Form
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $form
            ->schema([
                Forms\Components\Select::make('tenant_id')
                    ->label($isArabic ? 'المستأجر' : 'Tenant')
                    ->relationship('tenant', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Forms\Components\TextInput::make('slug')
                    ->label($isArabic ? 'الرابط' : 'Slug')
                    ->required()
                    ->maxLength(255)
                    ->rules([
                        fn (Get $get, ?Model $record) => Rule::unique('pages', 'slug')
                            ->where(function ($query) use ($get) {
                                $tenantId = $get('tenant_id');
                                if ($tenantId) {
                                    $query->where('tenant_id', $tenantId);
                                } else {
                                    $query->whereNull('tenant_id');
                                }
                            })
                            ->ignore($record),
                    ])
                    ->helperText($isArabic ? 'مثال: about-us — يمكن تكرار الرابط بين المصانع' : 'Example: about-us — unique per factory'),

                Forms\Components\TextInput::make('title')
                    ->label($isArabic ? 'العنوان' : 'Title')
                    ->required()
                    ->maxLength(255),

                Forms\Components\RichEditor::make('content')
                    ->label($isArabic ? 'المحتوى' : 'Content')
                    ->columnSpanFull()
                    ->toolbarButtons([
                        'bold',
                        'italic',
                        'underline',
                        'strike',
                        'link',
                        'bulletList',
                        'orderedList',
                        'h2',
                        'h3',
                        'blockquote',
                        'codeBlock',
                    ]),

                Forms\Components\Select::make('template')
                    ->label($isArabic ? 'القالب' : 'Template')
                    ->options([
                        'default' => $isArabic ? 'افتراضي' : 'Default',
                        'about' => $isArabic ? 'حول' : 'About',
                        'contact' => $isArabic ? 'تواصل معنا' : 'Contact',
                        'terms' => $isArabic ? 'الشروط والأحكام' : 'Terms & Conditions',
                        'privacy' => $isArabic ? 'سياسة الخصوصية' : 'Privacy Policy',
                    ])
                    ->default('default'),

                Forms\Components\Repeater::make('sections')
                    ->label($isArabic ? 'الأقسام' : 'Sections')
                    ->schema([
                        Forms\Components\TextInput::make('title')
                            ->label($isArabic ? 'العنوان' : 'Title'),

                        Forms\Components\RichEditor::make('content')
                            ->label($isArabic ? 'المحتوى' : 'Content'),

                        Forms\Components\FileUpload::make('image')
                            ->label($isArabic ? 'الصورة' : 'Image')
                            ->image()
                            ->directory('pages'),
                    ])
                    ->collapsible()
                    ->itemLabel(fn (array $state): ?string => $state['title'] ?? null),

                Forms\Components\Section::make($isArabic ? 'SEO' : 'SEO')
                    ->schema([
                        Forms\Components\TextInput::make('meta_title')
                            ->label($isArabic ? 'عنوان SEO' : 'SEO Title')
                            ->maxLength(255),

                        Forms\Components\Textarea::make('meta_description')
                            ->label($isArabic ? 'وصف SEO' : 'SEO Description')
                            ->rows(3),
                    ])
                    ->columns(2),

                Forms\Components\Toggle::make('is_published')
                    ->label($isArabic ? 'منشور' : 'Published')
                    ->default(true),

                Forms\Components\TextInput::make('sort_order')
                    ->label($isArabic ? 'ترتيب العرض' : 'Sort Order')
                    ->numeric()
                    ->default(0),
            ]);
    }

    public static function table(Table $table): Table
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('tenant.name')
                    ->label($isArabic ? 'المستأجر' : 'Tenant')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('slug')
                    ->label($isArabic ? 'الرابط' : 'Slug')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('title')
                    ->label($isArabic ? 'العنوان' : 'Title')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('template')
                    ->label($isArabic ? 'القالب' : 'Template')
                    ->badge()
                    ->sortable(),

                Tables\Columns\IconColumn::make('is_published')
                    ->label($isArabic ? 'منشور' : 'Published')
                    ->boolean()
                    ->sortable(),

                Tables\Columns\TextColumn::make('sort_order')
                    ->label($isArabic ? 'الترتيب' : 'Order')
                    ->sortable(),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label($isArabic ? 'آخر تحديث' : 'Last Updated')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tenant_id')
                    ->label($isArabic ? 'المستأجر' : 'Tenant')
                    ->relationship('tenant', 'name'),

                Tables\Filters\SelectFilter::make('template')
                    ->label($isArabic ? 'القالب' : 'Template')
                    ->options([
                        'default' => $isArabic ? 'افتراضي' : 'Default',
                        'about' => $isArabic ? 'حول' : 'About',
                        'contact' => $isArabic ? 'تواصل معنا' : 'Contact',
                        'terms' => $isArabic ? 'الشروط والأحكام' : 'Terms',
                        'privacy' => $isArabic ? 'الخصوصية' : 'Privacy',
                    ]),

                Tables\Filters\TernaryFilter::make('is_published')
                    ->label($isArabic ? 'منشور' : 'Published'),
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
            ->defaultSort('sort_order')
            ->emptyStateHeading($isArabic ? 'لا توجد صفحات بعد' : 'No pages yet')
            ->emptyStateDescription($isArabic
                ? 'أنشئ صفحات المنصّة (مثل من نحن) أو اربط الصفحة بمصنع معيّن.'
                : 'Create platform pages (such as About) or assign a page to a factory.');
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
            'index' => Pages\ListPages::route('/'),
            'create' => Pages\CreatePage::route('/create'),
            'edit' => Pages\EditPage::route('/{record}/edit'),
        ];
    }
}
