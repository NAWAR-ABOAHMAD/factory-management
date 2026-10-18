<?php

namespace App\Filament\Resources;

use App\Filament\Concerns\AccessesSystemAdminPanel;
use App\Filament\Resources\TenantRegistrationRequestResource\Pages;
use App\Models\Tenant;
use App\Models\TenantRegistrationRequest;
use App\Models\User;
use App\Support\FactoryRoles;
use App\Notifications\RegistrationRequestApproved;
use App\Notifications\RegistrationRequestRejected;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Notification as NotificationFacade;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class TenantRegistrationRequestResource extends Resource
{
    use AccessesSystemAdminPanel;

    protected static ?string $model = TenantRegistrationRequest::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = null;

    public static function getNavigationLabel(): string
    {
        $locale = app()->getLocale();

        return $locale === 'ar' ? 'طلبات التسجيل' : 'Registration Requests';
    }

    public static function getModelLabel(): string
    {
        $locale = app()->getLocale();

        return $locale === 'ar' ? 'طلب التسجيل' : 'Registration Request';
    }

    public static function form(Form $form): Form
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $form
            ->schema([
                Forms\Components\Section::make($isArabic ? 'معلومات الطلب' : 'Request Information')
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->label($isArabic ? 'رمز التسجيل' : 'Registration Code')
                            ->required()
                            ->maxLength(255)
                            ->disabled(fn ($record) => $record !== null),

                        Forms\Components\TextInput::make('factory_name')
                            ->label($isArabic ? 'اسم المصنع' : 'Factory Name')
                            ->required()
                            ->maxLength(255)
                            ->disabled(fn ($record) => $record !== null && $record->status !== 'pending'),

                        Forms\Components\TextInput::make('name')
                            ->label($isArabic ? 'اسم المدير' : 'Manager Name')
                            ->required()
                            ->maxLength(255)
                            ->disabled(fn ($record) => $record !== null && $record->status !== 'pending'),

                        Forms\Components\TextInput::make('email')
                            ->label($isArabic ? 'البريد الإلكتروني' : 'Email')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->disabled(fn ($record) => $record !== null && $record->status !== 'pending'),

                        Forms\Components\TextInput::make('phone')
                            ->label($isArabic ? 'رقم الهاتف' : 'Phone')
                            ->tel()
                            ->maxLength(255)
                            ->disabled(fn ($record) => $record !== null && $record->status !== 'pending'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make($isArabic ? 'معلومات الدومين' : 'Domain Information')
                    ->schema([
                        Forms\Components\TextInput::make('domain')
                            ->label($isArabic ? 'الدومين الكامل' : 'Full Domain')
                            ->maxLength(255)
                            ->helperText($isArabic ? 'مثال: factory.com' : 'Example: factory.com')
                            ->disabled(fn ($record) => $record !== null && $record->status !== 'pending'),

                        Forms\Components\TextInput::make('subdomain')
                            ->label($isArabic ? 'الدومين الفرعي' : 'Subdomain')
                            ->maxLength(255)
                            ->helperText($isArabic ? 'مثال: factory1' : 'Example: factory1')
                            ->disabled(fn ($record) => $record !== null && $record->status !== 'pending'),
                    ])
                    ->columns(2),

                Forms\Components\Section::make($isArabic ? 'حالة الطلب' : 'Request Status')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->label($isArabic ? 'الحالة' : 'Status')
                            ->options([
                                'pending' => $isArabic ? 'قيد الانتظار' : 'Pending',
                                'approved' => $isArabic ? 'موافق عليه' : 'Approved',
                                'rejected' => $isArabic ? 'مرفوض' : 'Rejected',
                            ])
                            ->disabled()
                            ->dehydrated(false),

                        Forms\Components\Select::make('tenant_id')
                            ->label($isArabic ? 'المصنع' : 'Tenant')
                            ->relationship('tenant', 'name')
                            ->searchable()
                            ->preload()
                            ->disabled(fn ($record) => $record === null || $record->status !== 'approved'),

                        Forms\Components\Select::make('reviewed_by')
                            ->label($isArabic ? 'راجع بواسطة' : 'Reviewed By')
                            ->relationship('reviewer', 'name')
                            ->disabled(),

                        Forms\Components\DateTimePicker::make('reviewed_at')
                            ->label($isArabic ? 'تاريخ المراجعة' : 'Reviewed At')
                            ->disabled(),

                        Forms\Components\Textarea::make('rejection_reason')
                            ->label($isArabic ? 'سبب الرفض' : 'Rejection Reason')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->visible(fn ($record) => $record && $record->status === 'rejected'),
                    ])
                    ->columns(2),

                Forms\Components\Textarea::make('notes')
                    ->label($isArabic ? 'ملاحظات' : 'Notes')
                    ->maxLength(65535)
                    ->columnSpanFull()
                    ->disabled(fn ($record) => $record !== null && $record->status !== 'pending'),
            ]);
    }

    public static function table(Table $table): Table
    {
        $locale = app()->getLocale();
        $isArabic = $locale === 'ar';

        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->label($isArabic ? 'الرمز' : 'Code')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('factory_name')
                    ->label($isArabic ? 'اسم المصنع' : 'Factory Name')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('name')
                    ->label($isArabic ? 'اسم المدير' : 'Manager Name')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('email')
                    ->label($isArabic ? 'البريد الإلكتروني' : 'Email')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                Tables\Columns\TextColumn::make('phone')
                    ->label($isArabic ? 'الهاتف' : 'Phone')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('domain')
                    ->label($isArabic ? 'الدومين' : 'Domain')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('subdomain')
                    ->label($isArabic ? 'الدومين الفرعي' : 'Subdomain')
                    ->searchable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('status')
                    ->label($isArabic ? 'الحالة' : 'Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'approved' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => $isArabic ? 'قيد الانتظار' : 'Pending',
                        'approved' => $isArabic ? 'موافق عليه' : 'Approved',
                        'rejected' => $isArabic ? 'مرفوض' : 'Rejected',
                        default => $state,
                    })
                    ->sortable(),

                Tables\Columns\TextColumn::make('tenant.name')
                    ->label($isArabic ? 'المصنع' : 'Tenant')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('reviewer.name')
                    ->label($isArabic ? 'راجع بواسطة' : 'Reviewed By')
                    ->sortable()
                    ->toggleable(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label($isArabic ? 'تاريخ الطلب' : 'Request Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label($isArabic ? 'الحالة' : 'Status')
                    ->options([
                        'pending' => $isArabic ? 'قيد الانتظار' : 'Pending',
                        'approved' => $isArabic ? 'موافق عليه' : 'Approved',
                        'rejected' => $isArabic ? 'مرفوض' : 'Rejected',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label($isArabic ? 'موافقة' : 'Approve')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->requiresConfirmation()
                    ->modalHeading($isArabic ? 'موافقة على طلب التسجيل' : 'Approve Registration Request')
                    ->modalDescription($isArabic ? 'هل أنت متأكد من الموافقة على هذا الطلب؟ سيتم إنشاء المصنع وحساب المدير.' : 'Are you sure you want to approve this request? A tenant and manager account will be created.')
                    ->action(function (TenantRegistrationRequest $record) use ($isArabic) {
                        // Check if domain or subdomain already exists
                        $domainExists = false;
                        $subdomainExists = false;
                        $existingDomain = null;
                        $existingSubdomain = null;

                        if ($record->domain) {
                            $existingTenant = Tenant::where('domain', $record->domain)->first();
                            if ($existingTenant) {
                                $domainExists = true;
                                $existingDomain = $record->domain;
                            }
                        }

                        if ($record->subdomain) {
                            $existingTenant = Tenant::where('subdomain', $record->subdomain)->first();
                            if ($existingTenant) {
                                $subdomainExists = true;
                                $existingSubdomain = $record->subdomain;
                            }
                        }

                        if ($domainExists || $subdomainExists) {
                            $errorParts = [];
                            if ($domainExists) {
                                $errorParts[] = $isArabic ? "الدومين '{$existingDomain}' موجود مسبقاً" : "Domain '{$existingDomain}' already exists";
                            }
                            if ($subdomainExists) {
                                $errorParts[] = $isArabic ? "الدومين الفرعي '{$existingSubdomain}' موجود مسبقاً" : "Subdomain '{$existingSubdomain}' already exists";
                            }

                            $errorMessage = ($isArabic ? 'خطأ: ' : 'Error: ').implode($isArabic ? ' و ' : ' and ', $errorParts);
                            $errorMessage .= $isArabic ? '. يرجى تعديل الطلب وإدخال دومين مختلف أو ترك حقل الدومين فارغاً.' : '. Please edit the request and enter a different domain or leave the domain field empty.';

                            Notification::make()
                                ->title($isArabic ? 'خطأ في الموافقة' : 'Approval Error')
                                ->body($errorMessage)
                                ->danger()
                                ->persistent()
                                ->send();

                            return;
                        }

                        // Create tenant (allow null domain/subdomain if not provided)
                        $tenant = Tenant::create([
                            'name' => $record->factory_name,
                            'domain' => $record->domain ?: null,
                            'subdomain' => $record->subdomain ?: null,
                            'is_active' => true,
                        ]);

                        // Create user account using the password from registration request
                        $user = User::provision([
                            'name' => $record->name,
                            'email' => $record->email,
                            'password' => $record->password,
                            'tenant_id' => $tenant->id,
                            'is_super_admin' => false,
                        ]);

                        setPermissionsTeamId($tenant->id);
                        $ownerRole = Role::firstOrCreate(
                            [
                                'name' => FactoryRoles::OWNER,
                                'guard_name' => 'web',
                                'tenant_id' => $tenant->id,
                            ],
                        );
                        $ownerRole->syncPermissions(Permission::all());
                        $user->syncRoles([]);
                        $user->assignRole($ownerRole);
                        setPermissionsTeamId(0);

                        // Update request
                        $record->update([
                            'status' => 'approved',
                            'tenant_id' => $tenant->id,
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                        ]);

                        // Increment code usage
                        if ($record->registrationCode) {
                            $record->registrationCode->incrementUsage();
                        }

                        Notification::make()
                            ->title($isArabic ? 'تمت الموافقة بنجاح' : 'Approved Successfully')
                            ->body($isArabic ? 'تم إنشاء المصنع وحساب المدير. يمكن للمستخدم الآن تسجيل الدخول بكلمة المرور التي أدخلها عند التسجيل.' : 'Tenant and manager account created. The user can now login with the password they entered during registration.')
                            ->success()
                            ->send();

                        NotificationFacade::route('mail', $record->email)
                            ->notify(new RegistrationRequestApproved($record->factory_name));
                    })
                    ->visible(fn (TenantRegistrationRequest $record) => $record->status === 'pending'),

                Tables\Actions\Action::make('reject')
                    ->label($isArabic ? 'رفض' : 'Reject')
                    ->icon('heroicon-o-x-circle')
                    ->color('danger')
                    ->form([
                        Forms\Components\Textarea::make('rejection_reason')
                            ->label($isArabic ? 'سبب الرفض' : 'Rejection Reason')
                            ->required()
                            ->maxLength(65535),
                    ])
                    ->action(function (TenantRegistrationRequest $record, array $data) use ($isArabic) {
                        $record->update([
                            'status' => 'rejected',
                            'reviewed_by' => auth()->id(),
                            'reviewed_at' => now(),
                            'rejection_reason' => $data['rejection_reason'],
                        ]);

                        Notification::make()
                            ->title($isArabic ? 'تم الرفض' : 'Rejected')
                            ->body($isArabic ? 'تم رفض الطلب بنجاح' : 'Request rejected successfully')
                            ->success()
                            ->send();

                        NotificationFacade::route('mail', $record->email)
                            ->notify(new RegistrationRequestRejected(
                                $record->factory_name,
                                $data['rejection_reason']
                            ));
                    })
                    ->visible(fn (TenantRegistrationRequest $record) => $record->status === 'pending'),

                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->poll('30s'); // Auto-refresh every 30 seconds for new requests
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTenantRegistrationRequests::route('/'),
            'create' => Pages\CreateTenantRegistrationRequest::route('/create'),
            'edit' => Pages\EditTenantRegistrationRequest::route('/{record}/edit'),
        ];
    }
}
