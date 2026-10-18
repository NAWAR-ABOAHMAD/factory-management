<?php

namespace App\Filament\Widgets;

use App\Models\WorkOrder;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class OpenWorkOrdersWidget extends BaseWidget
{
    protected static bool $isDiscovered = false;

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        $user = auth()->user();

        return $user
            && $user->tenant_id
            && ! $user->isSuperAdmin()
            && $user->can('view reports');
    }

    public function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->query(
                WorkOrder::query()
                    ->with('product')
                    ->whereNotIn('status', ['completed', 'cancelled'])
                    ->latest('id')
            )
            ->columns([
                Tables\Columns\TextColumn::make('number')
                    ->label($isArabic ? 'الرقم' : 'Number'),
                Tables\Columns\TextColumn::make('product.name')
                    ->label($isArabic ? 'المنتج' : 'Product'),
                Tables\Columns\TextColumn::make('quantity')
                    ->numeric()
                    ->label($isArabic ? 'الكمية' : 'Qty'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->label($isArabic ? 'الحالة' : 'Status'),
                Tables\Columns\TextColumn::make('due_date')
                    ->date()
                    ->label($isArabic ? 'الاستحقاق' : 'Due'),
            ])
            ->paginated(false);
    }

    protected function getTableHeading(): ?string
    {
        return app()->getLocale() === 'ar' ? 'أوامر العمل المفتوحة' : 'Open work orders';
    }
}
