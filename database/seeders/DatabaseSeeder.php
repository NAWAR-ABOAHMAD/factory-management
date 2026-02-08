<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\RawMaterial;
use App\Models\Product;
use App\Models\Supplier;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Seed roles and permissions
        $this->call(RolesSeeder::class);

        // Create admin user
        $admin = User::create([
            'name' => 'مدير النظام',
            'email' => 'admin@factory.com',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('مدير المصنع');

        // Create sample raw materials
        $materials = [
            ['name' => 'حديد', 'quantity_available' => 1000, 'unit' => 'كيلوغرام', 'min_quantity' => 200],
            ['name' => 'بلاستيك', 'quantity_available' => 500, 'unit' => 'كيلوغرام', 'min_quantity' => 100],
            ['name' => 'خشب', 'quantity_available' => 300, 'unit' => 'متر مكعب', 'min_quantity' => 50],
            ['name' => 'زجاج', 'quantity_available' => 200, 'unit' => 'متر مربع', 'min_quantity' => 40],
        ];

        foreach ($materials as $material) {
            RawMaterial::create($material);
        }

        // Create sample products
        $products = [
            ['name' => 'طاولة', 'description' => 'طاولة خشبية'],
            ['name' => 'كرسي', 'description' => 'كرسي بلاستيكي'],
            ['name' => 'نافذة', 'description' => 'نافذة زجاجية'],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create sample suppliers
        $suppliers = [
            ['name' => 'مورد الحديد', 'phone' => '0123456789', 'address' => 'القاهرة', 'rating' => 4.5],
            ['name' => 'مورد البلاستيك', 'phone' => '0123456790', 'address' => 'الإسكندرية', 'rating' => 4.0],
            ['name' => 'مورد الخشب', 'phone' => '0123456791', 'address' => 'الجيزة', 'rating' => 4.8],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}
