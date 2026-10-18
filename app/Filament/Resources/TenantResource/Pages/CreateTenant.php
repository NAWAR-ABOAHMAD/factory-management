<?php

namespace App\Filament\Resources\TenantResource\Pages;

use App\Filament\Resources\TenantResource;
use App\Models\User;
use App\Support\FactoryRoles;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    /** @var array{name: string, email: string, password: string}|null */
    protected ?array $ownerPayload = null;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->ownerPayload = [
            'name' => $data['owner_name'] ?? '',
            'email' => $data['owner_email'] ?? '',
            'password' => $data['owner_password'] ?? '',
        ];

        unset(
            $data['owner_name'],
            $data['owner_email'],
            $data['owner_password'],
            $data['owner_password_confirmation'],
        );

        return $data;
    }

    protected function afterCreate(): void
    {
        $tenant = $this->record;
        $p = $this->ownerPayload;

        if (empty($p['email']) || empty($p['password'])) {
            return;
        }

        setPermissionsTeamId($tenant->id);
        $ownerRole = Role::firstOrCreate(
            [
                'name' => FactoryRoles::OWNER,
                'guard_name' => 'web',
                'tenant_id' => $tenant->id,
            ],
        );
        $ownerRole->syncPermissions(Permission::all());

        $user = User::provision([
            'name' => $p['name'],
            'email' => $p['email'],
            'password' => Hash::make($p['password']),
            'tenant_id' => $tenant->id,
            'is_super_admin' => false,
        ]);

        $user->syncRoles([]);
        $user->assignRole($ownerRole);
        setPermissionsTeamId(0);

        $isAr = app()->getLocale() === 'ar';

        Notification::make()
            ->title($isAr ? 'تم إنشاء حساب صاحب المصنع' : 'Factory owner account created')
            ->body(
                $isAr
                    ? "يمكن لصاحب المصنع تسجيل الدخول من صفحة تسجيل الدخول العامة ثم يُوجَّه إلى لوحة المصنع، أو مباشرة: {$this->factoryLoginUrl()}"
                    : "The owner can sign in at the app login page (redirects to the factory panel) or open: {$this->factoryLoginUrl()}"
            )
            ->success()
            ->send();
    }

    protected function factoryLoginUrl(): string
    {
        return url('/factory/login');
    }
}
