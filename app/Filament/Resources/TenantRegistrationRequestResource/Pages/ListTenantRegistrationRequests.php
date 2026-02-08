<?php

namespace App\Filament\Resources\TenantRegistrationRequestResource\Pages;

use App\Filament\Resources\TenantRegistrationRequestResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTenantRegistrationRequests extends ListRecords
{
    protected static string $resource = TenantRegistrationRequestResource::class;

    protected function getHeaderActions(): array
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';
        
        $pendingCount = \App\Models\TenantRegistrationRequest::where('status', 'pending')->count();
        
        return [
            Actions\CreateAction::make()
                ->label($isArabic ? 'إنشاء طلب' : 'Create Request'),
            
            Actions\Action::make('pending')
                ->label($isArabic ? "الطلبات المعلقة ({$pendingCount})" : "Pending Requests ({$pendingCount})")
                ->badge($pendingCount > 0 ? $pendingCount : null)
                ->color('warning')
                ->url(fn () => static::getResource()::getUrl('index', ['tableFilters' => ['status' => ['value' => 'pending']]])),
        ];
    }
}
