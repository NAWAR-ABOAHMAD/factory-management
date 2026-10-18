<?php

namespace App\Filament\Pages;

use App\Filament\Widgets\SystemOverviewWidget;
use Filament\Pages\Dashboard as BaseDashboard;

class AdminDashboard extends BaseDashboard
{
    protected static string $view = 'filament.pages.admin-dashboard';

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
            SystemOverviewWidget::class,
        ];
    }

    public static function shouldRegisterNavigation(): bool
    {
        return filament()->getCurrentPanel()?->getId() === 'admin';
    }

    public function getColumns(): int | string | array
    {
        return 3;
    }
}
