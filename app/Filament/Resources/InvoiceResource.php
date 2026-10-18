<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesFactoryOrSystemAdminPanel;
use App\Filament\Concerns\ScopesToCurrentTenant;
use App\Filament\Resources\InvoiceResource\Pages;
use App\Models\Invoice;
use App\Support\FactoryNav;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceResource extends Resource
{
    use AccessesFactoryOrSystemAdminPanel;
    use ScopesToCurrentTenant;

    protected static ?string $model = Invoice::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?int $navigationSort = 3;

    protected static function getFactoryViewPermission(): string
    {
        return 'view invoices';
    }

    public static function getNavigationGroup(): ?string
    {
        return FactoryNav::sales();
    }

    public static function getNavigationLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'الفواتير' : 'Invoices';
    }

    public static function getModelLabel(): string
    {
        return app()->getLocale() === 'ar' ? 'فاتورة' : 'Invoice';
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
                Forms\Components\Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label($isArabic ? 'العميل' : 'Customer'),
                Forms\Components\Select::make('sales_order_id')
                    ->relationship('salesOrder', 'number')
                    ->searchable()
                    ->preload()
                    ->label($isArabic ? 'طلب البيع' : 'Sales order'),
                Forms\Components\TextInput::make('number')
                    ->maxLength(50)
                    ->label($isArabic ? 'الرقم' : 'Number'),
                Forms\Components\Select::make('status')
                    ->options([
                        'draft' => $isArabic ? 'مسودة' : 'Draft',
                        'issued' => $isArabic ? 'صادرة' : 'Issued',
                        'paid' => $isArabic ? 'مدفوعة' : 'Paid',
                        'cancelled' => $isArabic ? 'ملغاة' : 'Cancelled',
                    ])
                    ->required()
                    ->default('draft')
                    ->label($isArabic ? 'الحالة' : 'Status'),
                Forms\Components\TextInput::make('total')
                    ->numeric()
                    ->required()
                    ->label($isArabic ? 'الإجمالي' : 'Total'),
                Forms\Components\DatePicker::make('issued_at')
                    ->label($isArabic ? 'تاريخ الإصدار' : 'Issued at'),
                Forms\Components\DatePicker::make('paid_at')
                    ->label($isArabic ? 'تاريخ الدفع' : 'Paid at'),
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
                Tables\Columns\TextColumn::make('customer.name')
                    ->searchable()
                    ->label($isArabic ? 'العميل' : 'Customer'),
                Tables\Columns\TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'issued' => 'info',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->label($isArabic ? 'الحالة' : 'Status'),
                Tables\Columns\TextColumn::make('total')
                    ->money('SAR')
                    ->label($isArabic ? 'الإجمالي' : 'Total'),
                Tables\Columns\TextColumn::make('issued_at')
                    ->date()
                    ->label($isArabic ? 'الإصدار' : 'Issued'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvoices::route('/'),
            'create' => Pages\CreateInvoice::route('/create'),
            'edit' => Pages\EditInvoice::route('/{record}/edit'),
        ];
    }
}
