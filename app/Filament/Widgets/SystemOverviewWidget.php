<?php

namespace App\Filament\Widgets;

use App\Models\RegistrationCode;
use App\Models\Tenant;
use App\Models\TenantRegistrationRequest;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SystemOverviewWidget extends BaseWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = -2;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user?->isSuperAdmin() === true
            && filament()->getCurrentPanel()->getId() === 'admin';
    }

    protected function getStats(): array
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        $tenants = Tenant::count();
        $pendingRequests = TenantRegistrationRequest::where('status', 'pending')->count();
        $activeCodes = RegistrationCode::where('is_active', true)->count();

        return [
            Stat::make($isArabic ? 'المصانع (المستأجرون)' : 'Factories (tenants)', $tenants)
                ->description($isArabic ? 'إجمالي المستأجرين المسجلين' : 'Registered tenants')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('success'),

            Stat::make($isArabic ? 'طلبات التسجيل المعلقة' : 'Pending registration requests', $pendingRequests)
                ->description($isArabic ? 'بانتظار المراجعة' : 'Awaiting review')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('warning'),

            Stat::make($isArabic ? 'رموز التسجيل النشطة' : 'Active registration codes', $activeCodes)
                ->description($isArabic ? 'رموز صالحة للاستخدام' : 'Valid codes')
                ->descriptionIcon('heroicon-m-key')
                ->color('info'),
        ];
    }
}
