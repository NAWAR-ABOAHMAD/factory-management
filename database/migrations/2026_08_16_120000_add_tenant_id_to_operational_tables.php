<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var list<string>
     */
    private array $tables = [
        'raw_materials',
        'products',
        'suppliers',
        'raw_material_orders',
        'raw_material_order_items',
        'production_tracks',
        'raw_material_movements',
        'product_movements',
        'product_materials',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->foreignId('tenant_id')
                    ->nullable()
                    ->constrained()
                    ->cascadeOnDelete();
            });
        }

        $tenantId = DB::table('tenants')->orderBy('id')->value('id');
        if ($tenantId) {
            foreach ($this->tables as $tableName) {
                DB::table($tableName)->whereNull('tenant_id')->update(['tenant_id' => $tenantId]);
            }
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropConstrainedForeignId('tenant_id');
            });
        }
    }
};
