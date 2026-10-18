<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\RawMaterialOrder;
use App\Models\SalesOrder;
use App\Models\WorkOrder;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static bool $isDiscovered = false;

    public static function canView(): bool
    {
        $user = auth()->user();
        if (! $user) {
            return false;
        }

        return filament()->getCurrentPanel()->getId() === 'factory'
            && $user->tenant_id !== null
            && ! $user->isSuperAdmin();
    }

    protected function getStats(): array
    {
        $lowStockMaterials = RawMaterial::whereColumn('quantity_available', '<=', 'min_quantity')->count();
        $fgStock = Product::query()->sum('quantity_on_hand');
        $openWorkOrders = WorkOrder::query()->whereNotIn('status', ['completed', 'cancelled'])->count();
        $pendingOrders = RawMaterialOrder::where('status', 'pending')->count();
        $openSales = SalesOrder::query()->whereNotIn('status', ['fulfilled', 'cancelled'])->count();

        $isArabic = app()->getLocale() === 'ar';

        return [
            Stat::make($isArabic ? 'مواد منخفضة المخزون' : 'Low stock materials', $lowStockMaterials)
                ->description($isArabic ? 'تحتاج إعادة تموين' : 'Need restocking')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),

            Stat::make($isArabic ? 'مخزون تام' : 'Finished goods', number_format((float) $fgStock, 2))
                ->description($isArabic ? 'كمية المنتجات الجاهزة' : 'On-hand finished goods')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success'),

            Stat::make($isArabic ? 'أوامر عمل مفتوحة' : 'Open work orders', $openWorkOrders)
                ->description($isArabic ? 'إنتاج MES جارٍ' : 'Active MES jobs')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('info'),

            Stat::make($isArabic ? 'طلبات بيع مفتوحة' : 'Open sales', $openSales)
                ->description($isArabic ? ($pendingOrders.' أوامر شراء معلّقة') : ($pendingOrders.' pending POs'))
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning'),
        ];
    }
}
