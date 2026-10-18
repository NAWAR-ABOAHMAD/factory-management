<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\WorkOrderResource\Pages;
use App\Filament\Resources\WorkOrderResource\RelationManagers;
use App\Models\Warehouse;
use App\Models\WorkOrder;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class WorkOrderResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = WorkOrder::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?int $navigationSort = 2;

    protected static function getFactoryViewPermission(): string
    {
        return 'view work orders';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::mes();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'أوامر العمل' : 'Work orders';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'أمر عمل' : 'Work order';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getNavigationLabel();
    }

    public static function form(Form $form): Form
    {
        $isArabic = app()->getLocale() === 'ar';

        return $form
            ->schema([
                Forms\Components\Select::make('product_id')
                    ->relationship('product', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->disabled(fn (?Model $record) => $record instanceof WorkOrder && $record->status !== 'draft')
                    ->label($isArabic ? 'المنتج' : 'Product'),
                Forms\Components\Select::make('sales_order_id')
                    ->relationship('salesOrder', 'number')
                    ->searchable()
                    ->preload()
                    ->label($isArabic ? 'طلب البيع' : 'Sales order'),
                Forms\Components\Select::make('warehouse_id')
                    ->relationship('warehouse', 'name')
                    ->default(fn () => Warehouse::query()->where('is_default', true)->value('id'))
                    ->label($isArabic ? 'المستودع' : 'Warehouse'),
                Forms\Components\TextInput::make('quantity')
                    ->numeric()
                    ->required()
                    ->minValue(0.01)
                    ->disabled(fn (?Model $record) => $record instanceof WorkOrder && $record->status !== 'draft')
                    ->label($isArabic ? 'الكمية' : 'Quantity'),
                Forms\Components\DatePicker::make('due_date')
                    ->label($isArabic ? 'تاريخ الاستحقاق' : 'Due date'),
                Forms\Components\Textarea::make('notes')
                    ->columnSpanFull()
                    ->label($isArabic ? 'ملاحظات' : 'Notes'),
                Forms\Components\Placeholder::make('status_display')
                    ->label($isArabic ? 'الحالة' : 'Status')
                    ->content(fn (?WorkOrder $record) => $record?->status ?? 'draft')
                    ->visibleOn('edit'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $isArabic = app()->getLocale() === 'ar';

        return $table
            ->defaultSort('id', 'desc')
            ->columns([
                Tables\Columns\TextColumn::make('number')
                    ->searchable()
                    ->label($isArabic ? 'الرقم' : 'Number'),
                Tables\Columns\TextColumn::make('product.name')
                    ->searchable()
                    ->label($isArabic ? 'المنتج' : 'Product'),
                Tables\Columns\TextColumn::make('quantity')
                    ->numeric()
                    ->label($isArabic ? 'الكمية' : 'Qty'),
                Tables\Columns\TextColumn::make('qty_completed')
                    ->numeric()
                    ->label($isArabic ? 'مكتمل' : 'Completed'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'in_progress' => 'info',
                        'released' => 'warning',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->label($isArabic ? 'الحالة' : 'Status'),
                Tables\Columns\TextColumn::make('due_date')
                    ->date()
                    ->label($isArabic ? 'الاستحقاق' : 'Due'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft' => 'draft',
                        'released' => 'released',
                        'in_progress' => 'in_progress',
                        'completed' => 'completed',
                    ])
                    ->label($isArabic ? 'الحالة' : 'Status'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [
            RelationManagers\OperationsRelationManager::class,
            RelationManagers\InspectionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListWorkOrders::route('/'),
            'create' => Pages\CreateWorkOrder::route('/create'),
            'edit' => Pages\EditWorkOrder::route('/{record}/edit'),
        ];
    }
}
