<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view raw materials',
            'create raw materials',
            'edit raw materials',
            'delete raw materials',
            'view products',
            'create products',
            'edit products',
            'delete products',
            'view production',
            'create production',
            'edit production',
            'delete production',
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',
            'approve orders',
            'view suppliers',
            'create suppliers',
            'edit suppliers',
            'delete suppliers',
            'view reports',
            'manage settings',
            'manage users',
            'manage roles',
            'view customers',
            'create customers',
            'edit customers',
            'delete customers',
            'view sales',
            'create sales',
            'edit sales',
            'delete sales',
            'view work orders',
            'create work orders',
            'edit work orders',
            'delete work orders',
            'view quality',
            'create quality',
            'edit quality',
            'delete quality',
            'view warehouses',
            'create warehouses',
            'edit warehouses',
            'delete warehouses',
            'view invoices',
            'create invoices',
            'edit invoices',
            'delete invoices',
            'view work centers',
            'create work centers',
            'edit work centers',
            'delete work centers',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        setPermissionsTeamId(0);

        $superAdmin = Role::firstOrCreate(
            ['name' => 'Super Admin', 'guard_name' => 'web', 'tenant_id' => null],
        );
        $superAdmin->syncPermissions(Permission::all());
    }
}
