<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\FactoryReportsOverview;
use App\Filament\Widgets\OpenWorkOrdersWidget;
use App\Support\FactoryNav;
use Filament\Pages\Page;

class FactoryReports extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.factory-reports';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user
            && $user->tenant_id
            && ! $user->isSuperAdmin()
            && filament()->getCurrentPanel()->getId() === 'factory'
            && $user->can('view reports');
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::reports();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'لوحة التقارير' : 'Reports';
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    protected function getHeaderWidgets(): array
    {
        return [
            FactoryReportsOverview::class,
            OpenWorkOrdersWidget::class,
        ];
    }
}
