<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tenant_registration_requests', function (Blueprint $table) {
            $table->id();
            $table->string('code'); // Registration code used
            $table->string('factory_name'); // اسم المصنع
            $table->string('name'); // اسم المدير
            $table->string('email')->unique();
            $table->string('phone')->nullable();
            $table->string('domain')->nullable(); // الدومين المطلوب
            $table->string('subdomain')->nullable(); // الدومين الفرعي المطلوب
            $table->text('notes')->nullable(); // ملاحظات إضافية
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->foreignId('tenant_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tenant_registration_requests');
    }
};
