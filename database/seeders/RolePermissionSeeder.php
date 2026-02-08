<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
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
            'view orders',
            'create orders',
            'edit orders',
            'approve orders',
            'view reports',
            'manage users',
        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        // Create roles and assign permissions
        $factoryManager = Role::create(['name' => 'مدير المصنع']);
        $factoryManager->givePermissionTo(Permission::all());

        $warehouseEmployee = Role::create(['name' => 'موظف المخزن']);
        $warehouseEmployee->givePermissionTo([
            'view raw materials',
            'create raw materials',
            'edit raw materials',
            'view orders',
            'create orders',
        ]);

        $productionEmployee = Role::create(['name' => 'موظف الإنتاج']);
        $productionEmployee->givePermissionTo([
            'view products',
            'view production',
            'create production',
            'edit production',
        ]);

        $reportViewer = Role::create(['name' => 'مراقب التقارير']);
        $reportViewer->givePermissionTo([
            'view raw materials',
            'view products',
            'view production',
            'view orders',
            'view reports',
        ]);
    }
}
