<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\User;
use App\Support\FactoryRoles;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call(RolesSeeder::class);

        setPermissionsTeamId(0);
        $systemOwner = User::firstOrCreate(
            ['email' => 'owner@system.test'],
            [
                'name' => 'صاحب النظام',
                'password' => Hash::make('password'),
                'is_super_admin' => true,
                'tenant_id' => null,
            ]
        );
        $systemOwner->syncRoles([]);
        $systemOwner->assignRole(Role::findByName('Super Admin', 'web'));

        $demoTenant = Tenant::firstOrCreate(
            ['subdomain' => 'demo-factory'],
            [
                'name' => 'مصنع تجريبي',
                'domain' => null,
                'is_active' => true,
            ]
        );

        setPermissionsTeamId($demoTenant->id);
        $factoryOwnerRole = Role::firstOrCreate(
            [
                'name' => FactoryRoles::OWNER,
                'guard_name' => 'web',
                'tenant_id' => $demoTenant->id,
            ],
        );
        $factoryOwnerRole->syncPermissions(Permission::all());

        $factoryManager = User::firstOrCreate(
            ['email' => 'manager@factory.test'],
            [
                'name' => 'مدير المصنع التجريبي',
                'password' => Hash::make('password'),
                'is_super_admin' => false,
                'tenant_id' => $demoTenant->id,
            ]
        );
        $factoryManager->syncRoles([]);
        $factoryManager->assignRole($factoryOwnerRole);

        $materials = [
            ['name' => 'حديد', 'quantity_available' => 1000, 'unit' => 'كيلوغرام', 'min_quantity' => 200],
            ['name' => 'بلاستيك', 'quantity_available' => 500, 'unit' => 'كيلوغرام', 'min_quantity' => 100],
            ['name' => 'خشب', 'quantity_available' => 300, 'unit' => 'متر مكعب', 'min_quantity' => 50],
            ['name' => 'زجاج', 'quantity_available' => 200, 'unit' => 'متر مربع', 'min_quantity' => 40],
        ];

        foreach ($materials as $material) {
            RawMaterial::firstOrCreate(['name' => $material['name']], $material);
        }

        $products = [
            ['name' => 'طاولة', 'description' => 'طاولة خشبية'],
            ['name' => 'كرسي', 'description' => 'كرسي بلاستيكي'],
            ['name' => 'نافذة', 'description' => 'نافذة زجاجية'],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['name' => $product['name']], $product);
        }

        $suppliers = [
            ['name' => 'مورد الحديد', 'phone' => '0123456789', 'address' => 'القاهرة', 'rating' => 4.5],
            ['name' => 'مورد البلاستيك', 'phone' => '0123456790', 'address' => 'الإسكندرية', 'rating' => 4.0],
            ['name' => 'مورد الخشب', 'phone' => '0123456791', 'address' => 'الجيزة', 'rating' => 4.8],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::firstOrCreate(['name' => $supplier['name']], $supplier);
        }
    }
}
