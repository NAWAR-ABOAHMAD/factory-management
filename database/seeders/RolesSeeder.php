<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            // Raw Materials
            'view raw materials',
            'create raw materials',
            'edit raw materials',
            'delete raw materials',
            
            // Products
            'view products',
            'create products',
            'edit products',
            'delete products',
            
            // Production
            'view production',
            'create production',
            'edit production',
            'delete production',
            
            // Orders
            'view orders',
            'create orders',
            'edit orders',
            'delete orders',
            'approve orders',
            
            // Reports
            'view reports',
            
            // Settings
            'manage settings',
            'manage users',
            'manage roles',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        // Super Admin Role
        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin']);
        $superAdmin->givePermissionTo(Permission::all());

        // Factory Manager (مدير المصنع)
        $factoryManager = Role::firstOrCreate(['name' => 'مدير المصنع']);
        $factoryManager->givePermissionTo([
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
            'approve orders',
            'view reports',
            'manage settings',
            'manage users',
            'manage roles',
        ]);

        // Project Manager (مدير المشروع)
        $projectManager = Role::firstOrCreate(['name' => 'مدير المشروع']);
        $projectManager->givePermissionTo([
            'view raw materials',
            'view products',
            'view production',
            'create production',
            'edit production',
            'view orders',
            'create orders',
            'edit orders',
            'view reports',
        ]);

        // Monitor (مراقب المشروع)
        $monitor = Role::firstOrCreate(['name' => 'مراقب المشروع']);
        $monitor->givePermissionTo([
            'view raw materials',
            'view products',
            'view production',
            'view orders',
            'view reports',
        ]);

        // Worker (عامل)
        $worker = Role::firstOrCreate(['name' => 'عامل']);
        $worker->givePermissionTo([
            'view raw materials',
            'view products',
            'view production',
        ]);
    }
}
