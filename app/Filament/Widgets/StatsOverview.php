<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use App\Models\ProductionTrack;
use App\Models\RawMaterial;
use App\Models\RawMaterialOrder;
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
        $totalProducts = Product::count();
        $activeProductions = ProductionTrack::whereNotIn('status', ['completed'])->count();
        $pendingOrders = RawMaterialOrder::where('status', 'pending')->count();

        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return [
            Stat::make($isArabic ? 'المواد الخام منخفضة المخزون' : 'Low Stock Raw Materials', $lowStockMaterials)
                ->description($isArabic ? 'مواد تحتاج إلى إعادة تموين' : 'Materials need restocking')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger')
                ->chart([7, 3, 4, 5, 6, 3, 5]),

            Stat::make($isArabic ? 'إجمالي المنتجات' : 'Total Products', $totalProducts)
                ->description($isArabic ? 'جميع المنتجات في النظام' : 'All products in system')
                ->descriptionIcon('heroicon-m-cube')
                ->color('success')
                ->chart([3, 5, 4, 6, 7, 8, 9]),

            Stat::make($isArabic ? 'الإنتاج النشط' : 'Active Production', $activeProductions)
                ->description($isArabic ? 'مسارات الإنتاج الجارية' : 'Active production tracks')
                ->descriptionIcon('heroicon-m-cog-6-tooth')
                ->color('info')
                ->chart([2, 3, 4, 5, 4, 3, 4]),

            Stat::make($isArabic ? 'الطلبات المعلقة' : 'Pending Orders', $pendingOrders)
                ->description($isArabic ? 'طلبات في انتظار الموافقة' : 'Orders awaiting approval')
                ->descriptionIcon('heroicon-m-clock')
                ->color('warning')
                ->chart([5, 4, 3, 5, 6, 7, 6]),
        ];
    }
}
