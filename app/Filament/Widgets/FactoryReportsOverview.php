<?php

namespace App\Filament\Widgets;

use App\Models\Invoice;
use App\Models\Product;
use App\Models\QualityInspection;
use App\Models\RawMaterial;
use App\Models\SalesOrder;
use App\Models\WorkOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FactoryReportsOverview extends BaseWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user
            && $user->tenant_id
            && ! $user->isSuperAdmin()
            && $user->can('view reports');
    }

    protected function getStats(): array
    {
        $isArabic = app()->getLocale() === 'ar';
        $openWorkOrders = WorkOrder::query()->whereNotIn('status', ['completed', 'cancelled'])->count();
        $fgStock = Product::query()->sum('quantity_on_hand');
        $openSales = SalesOrder::query()->whereNotIn('status', ['fulfilled', 'cancelled'])->count();
        $unpaidInvoices = Invoice::query()->where('status', 'issued')->sum('total');
        $lowStock = RawMaterial::query()->whereColumn('quantity_available', '<=', 'min_quantity')->count();
        $failedQuality = QualityInspection::query()->where('result', 'fail')->count();

        return [
            Stat::make($isArabic ? 'أوامر عمل مفتوحة' : 'Open work orders', $openWorkOrders)
                ->color('warning'),
            Stat::make($isArabic ? 'مخزون تام' : 'Finished goods', number_format((float) $fgStock, 2))
                ->color('success'),
            Stat::make($isArabic ? 'طلبات بيع مفتوحة' : 'Open sales orders', $openSales)
                ->color('info'),
            Stat::make($isArabic ? 'فواتير غير مدفوعة' : 'Unpaid invoices', number_format((float) $unpaidInvoices, 2))
                ->color('danger'),
            Stat::make($isArabic ? 'مواد منخفضة' : 'Low stock items', $lowStock)
                ->color('danger'),
            Stat::make($isArabic ? 'فحوصات راسبة' : 'Failed inspections', $failedQuality)
                ->color('danger'),
        ];
    }
}
