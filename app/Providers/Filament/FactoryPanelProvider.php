<?php

namespace App\Providers\Filament;

use App\Filament\Pages\FactoryDashboard;
use App\Filament\Pages\FactoryReports;
use App\Filament\Pages\ManageFactoryLanding;
use App\Filament\Resources\CustomerResource;
use App\Filament\Resources\InvoiceResource;
use App\Filament\Resources\ProductResource;
use App\Filament\Resources\QualityInspectionResource;
use App\Filament\Resources\RawMaterialMovementResource;
use App\Filament\Resources\RawMaterialOrderResource;
use App\Filament\Resources\RawMaterialResource;
use App\Filament\Resources\SalesOrderResource;
use App\Filament\Resources\SupplierResource;
use App\Filament\Resources\TenantRoleResource;
use App\Filament\Resources\TenantUserResource;
use App\Filament\Resources\WarehouseResource;
use App\Filament\Resources\WorkCenterResource;
use App\Filament\Resources\WorkOrderResource;
use App\Filament\Widgets\StatsOverview;
use App\Http\Middleware\SetFilamentLocale;
use App\Http\Middleware\SetPermissionTeamFromAuthUser;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class FactoryPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('factory')
            ->path('factory')
            ->login()
            ->brandName(fn (): string => app()->getLocale() === 'ar' ? 'لوحة المصنع' : 'Factory dashboard')
            ->colors([
                'primary' => Color::Emerald,
                'gray' => Color::Slate,
            ])
            ->resources([
                TenantRoleResource::class,
                TenantUserResource::class,
                RawMaterialResource::class,
                ProductResource::class,
                WarehouseResource::class,
                SupplierResource::class,
                RawMaterialMovementResource::class,
                RawMaterialOrderResource::class,
                CustomerResource::class,
                SalesOrderResource::class,
                InvoiceResource::class,
                WorkCenterResource::class,
                WorkOrderResource::class,
                QualityInspectionResource::class,
            ])
            ->pages([
                FactoryDashboard::class,
                FactoryReports::class,
                ManageFactoryLanding::class,
            ])
            ->widgets([
                StatsOverview::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                SetPermissionTeamFromAuthUser::class,
                SetFilamentLocale::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
