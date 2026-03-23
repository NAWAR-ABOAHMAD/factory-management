<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration
{
    protected string $teamsKey = 'tenant_id';

    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $pivotRole = config('permission.column_names.role_pivot_key') ?: 'role_id';
        $pivotPermission = config('permission.column_names.permission_pivot_key') ?: 'permission_id';
        $teamsKey = $this->teamsKey;

        Schema::disableForeignKeyConstraints();

        if (! Schema::hasColumn($tableNames['roles'], $teamsKey)) {
            Schema::table($tableNames['roles'], function (Blueprint $table) use ($teamsKey) {
                $table->unsignedBigInteger($teamsKey)->nullable()->after('id');
                $table->index($teamsKey, 'roles_tenant_id_index');
            });
            Schema::table($tableNames['roles'], function (Blueprint $table) {
                $table->dropUnique(['name', 'guard_name']);
            });
            Schema::table($tableNames['roles'], function (Blueprint $table) use ($teamsKey) {
                $table->unique([$teamsKey, 'name', 'guard_name'], 'roles_tenant_name_guard_unique');
            });
        }

        if (! Schema::hasColumn($tableNames['model_has_permissions'], $teamsKey)) {
            Schema::table($tableNames['model_has_permissions'], function (Blueprint $table) use ($tableNames, $teamsKey, $pivotPermission) {
                $table->unsignedBigInteger($teamsKey)->default(0);
                $table->index($teamsKey, 'model_has_permissions_tenant_id_index');
                if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                    $table->dropForeign([$pivotPermission]);
                }
                $table->dropPrimary();
                $table->primary(
                    [$teamsKey, $pivotPermission, 'model_id', 'model_type'],
                    'model_has_permissions_permission_model_type_primary'
                );
                if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                    $table->foreign($pivotPermission)
                        ->references('id')
                        ->on($tableNames['permissions'])
                        ->cascadeOnDelete();
                }
            });
        }

        if (! Schema::hasColumn($tableNames['model_has_roles'], $teamsKey)) {
            Schema::table($tableNames['model_has_roles'], function (Blueprint $table) use ($tableNames, $teamsKey, $pivotRole) {
                $table->unsignedBigInteger($teamsKey)->default(0);
                $table->index($teamsKey, 'model_has_roles_tenant_id_index');
                if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                    $table->dropForeign([$pivotRole]);
                }
                $table->dropPrimary();
                $table->primary(
                    [$teamsKey, $pivotRole, 'model_id', 'model_type'],
                    'model_has_roles_role_model_type_primary'
                );
                if (Schema::getConnection()->getDriverName() !== 'sqlite') {
                    $table->foreign($pivotRole)
                        ->references('id')
                        ->on($tableNames['roles'])
                        ->cascadeOnDelete();
                }
            });
        }

        DB::table($tableNames['model_has_roles'])->delete();
        DB::table($tableNames['model_has_permissions'])->delete();
        DB::table($tableNames['role_has_permissions'])->delete();
        DB::table($tableNames['roles'])->delete();

        Schema::enableForeignKeyConstraints();

        app()[PermissionRegistrar::class]->forgetCachedPermissions();
    }

    public function down(): void
    {
        // Reverting composite PK changes safely is environment-specific; keep empty for production use migrate:fresh in dev.
    }
};
