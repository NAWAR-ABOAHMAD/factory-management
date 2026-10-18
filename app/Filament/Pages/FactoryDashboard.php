<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\StatsOverview;
use Filament\Pages\Dashboard as BaseDashboard;

class FactoryDashboard extends BaseDashboard
{
    protected static string $view = 'filament.pages.factory-dashboard';

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'لوحة التحكم' : 'Dashboard';
    }

    public function getTitle(): string
    {
        return static::getNavigationLabel();
    }

    public function getWidgets(): array
    {
        return [
            StatsOverview::class,
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return filament()->getCurrentPanel()?->getId() === 'factory';
    }

    public function getColumns(): int | string | array
    {
        return 2;
    }
}
