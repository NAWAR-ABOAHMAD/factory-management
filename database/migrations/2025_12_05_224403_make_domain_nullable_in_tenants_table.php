<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            // Make domain nullable
            $table->string('domain')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $rows = DB::table('tenants')
            ->where(function ($query) {
                $query->whereNull('domain')->orWhere('domain', '');
            })
            ->orderBy('id')
            ->get(['id']);

        foreach ($rows as $row) {
            DB::table('tenants')->where('id', $row->id)->update([
                'domain' => 'tenant-'.$row->id.'.placeholder.local',
            ]);
        }

        Schema::table('tenants', function (Blueprint $table) {
            $table->string('domain')->nullable(false)->change();
        });
    }
};
