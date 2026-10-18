<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pages', function (Blueprint $table) {
            $table->dropUnique(['slug']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->unique(['tenant_id', 'slug']);
        });

        $keepIds = DB::table('home_page_settings')
            ->selectRaw('MIN(id) as id')
            ->groupBy('tenant_id')
            ->pluck('id');

        if ($keepIds->isNotEmpty()) {
            DB::table('home_page_settings')->whereNotIn('id', $keepIds)->delete();
        }

        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->unique('tenant_id');
        });
    }

    public function down(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->dropUnique(['tenant_id']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropUnique(['tenant_id', 'slug']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->unique('slug');
        });
    }
};
