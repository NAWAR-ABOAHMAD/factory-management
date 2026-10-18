<?php

namespace Database\Seeders;

use App\Models\Customer;
use App\Models\Page;
use App\Models\Product;
use App\Models\ProductMaterial;
use App\Models\RawMaterial;
use App\Models\Supplier;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Warehouse;
use App\Models\WorkCenter;
use App\Support\FactoryRoles;
use App\Support\TenantContext;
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
        $systemOwner = User::query()->where('email', 'owner@system.test')->first();
        if (! $systemOwner) {
            $systemOwner = User::provision([
                'name' => 'صاحب النظام',
                'email' => 'owner@system.test',
                'password' => Hash::make('password'),
                'is_super_admin' => true,
                'tenant_id' => null,
            ]);
        }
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

        $factoryManager = User::query()->where('email', 'manager@factory.test')->first();
        if (! $factoryManager) {
            $factoryManager = User::provision([
                'name' => 'مدير المصنع التجريبي',
                'email' => 'manager@factory.test',
                'password' => Hash::make('password'),
                'is_super_admin' => false,
                'tenant_id' => $demoTenant->id,
            ]);
        }
        $factoryManager->syncRoles([]);
        $factoryManager->assignRole($factoryOwnerRole);

        $platformPages = [
            ['slug' => 'about', 'title' => 'من نحن', 'template' => 'about', 'sort_order' => 1, 'content' => '<p>منصة متعددة المستأجرين لإدارة المصانع: مخزون، إنتاج، مبيعات، وجودة.</p>'],
            ['slug' => 'contact', 'title' => 'تواصل معنا', 'template' => 'contact', 'sort_order' => 2, 'content' => '<p>للدعم والاستفسارات تواصل مع إدارة المنصّة.</p>'],
            ['slug' => 'terms', 'title' => 'الشروط والأحكام', 'template' => 'terms', 'sort_order' => 3, 'content' => '<p>باستخدام المنصّة فإنك توافق على شروط الاستخدام الخاصة بنظام إدارة المصانع.</p>'],
            ['slug' => 'privacy', 'title' => 'سياسة الخصوصية', 'template' => 'privacy', 'sort_order' => 4, 'content' => '<p>نحتفظ ببيانات كل مصنع معزولة عن المصانع الأخرى ولا نشاركها خارج المنصّة.</p>'],
        ];
        foreach ($platformPages as $page) {
            Page::firstOrCreate(
                ['slug' => $page['slug'], 'tenant_id' => null],
                $page + ['is_published' => true]
            );
        }

        TenantContext::using($demoTenant->id, function () use ($demoTenant) {
            $materials = [
                ['name' => 'حديد', 'quantity_available' => 1000, 'unit' => 'كيلوغرام', 'min_quantity' => 200, 'unit_cost' => 12],
                ['name' => 'بلاستيك', 'quantity_available' => 500, 'unit' => 'كيلوغرام', 'min_quantity' => 100, 'unit_cost' => 8],
                ['name' => 'خشب', 'quantity_available' => 300, 'unit' => 'متر مكعب', 'min_quantity' => 50, 'unit_cost' => 40],
                ['name' => 'زجاج', 'quantity_available' => 200, 'unit' => 'متر مربع', 'min_quantity' => 40, 'unit_cost' => 25],
            ];

            foreach ($materials as $material) {
                RawMaterial::updateOrCreate(
                    ['name' => $material['name'], 'tenant_id' => $demoTenant->id],
                    $material
                );
            }

            $products = [
                ['name' => 'طاولة', 'description' => 'طاولة خشبية', 'sku' => 'TBL-001', 'unit_price' => 850, 'unit_cost' => 320, 'bom' => ['خشب' => 2, 'حديد' => 1]],
                ['name' => 'كرسي', 'description' => 'كرسي بلاستيكي', 'sku' => 'CHR-001', 'unit_price' => 220, 'unit_cost' => 70, 'bom' => ['بلاستيك' => 3]],
                ['name' => 'نافذة', 'description' => 'نافذة زجاجية', 'sku' => 'WIN-001', 'unit_price' => 640, 'unit_cost' => 210, 'bom' => ['زجاج' => 2, 'خشب' => 1]],
            ];

            foreach ($products as $productData) {
                $bom = $productData['bom'];
                unset($productData['bom']);
                $product = Product::updateOrCreate(
                    ['name' => $productData['name'], 'tenant_id' => $demoTenant->id],
                    $productData
                );

                foreach ($bom as $materialName => $qty) {
                    $material = RawMaterial::query()->where('name', $materialName)->first();
                    if (! $material) {
                        continue;
                    }
                    ProductMaterial::updateOrCreate(
                        [
                            'product_id' => $product->id,
                            'raw_material_id' => $material->id,
                            'tenant_id' => $demoTenant->id,
                        ],
                        ['quantity_required' => $qty]
                    );
                }
            }

            $suppliers = [
                ['name' => 'مورد الحديد', 'phone' => '0123456789', 'address' => 'القاهرة', 'rating' => 4.5],
                ['name' => 'مورد البلاستيك', 'phone' => '0123456790', 'address' => 'الإسكندرية', 'rating' => 4.0],
                ['name' => 'مورد الخشب', 'phone' => '0123456791', 'address' => 'الجيزة', 'rating' => 4.8],
            ];

            foreach ($suppliers as $supplier) {
                Supplier::firstOrCreate(
                    ['name' => $supplier['name'], 'tenant_id' => $demoTenant->id],
                    $supplier
                );
            }

            Warehouse::firstOrCreate(
                ['code' => 'MAIN', 'tenant_id' => $demoTenant->id],
                ['name' => 'المستودع الرئيسي', 'is_default' => true]
            );

            $centers = [
                ['name' => 'التجميع', 'code' => 'ASM', 'type' => 'assembly', 'sort_order' => 1],
                ['name' => 'التشطيب', 'code' => 'FIN', 'type' => 'finishing', 'sort_order' => 2],
                ['name' => 'التغليف', 'code' => 'PKG', 'type' => 'packaging', 'sort_order' => 3],
            ];
            foreach ($centers as $center) {
                WorkCenter::firstOrCreate(
                    ['code' => $center['code'], 'tenant_id' => $demoTenant->id],
                    $center + ['is_active' => true]
                );
            }

            Customer::firstOrCreate(
                ['email' => 'buyer@demo.test', 'tenant_id' => $demoTenant->id],
                [
                    'name' => 'عميل تجريبي',
                    'phone' => '0500000000',
                    'address' => 'الرياض',
                ]
            );

            Page::firstOrCreate(
                ['slug' => 'about', 'tenant_id' => $demoTenant->id],
                [
                    'title' => 'عن المصنع',
                    'template' => 'about',
                    'sort_order' => 1,
                    'is_published' => true,
                    'content' => '<p>مصنع تجريبي لعرض دورة الإنتاج والمبيعات داخل المنصّة.</p>',
                ]
            );
        });
    }
}
