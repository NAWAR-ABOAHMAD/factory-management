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
        Schema::create('home_page_settings', function (Blueprint $table) {
            $table->id();
            
            // Hero Section
            $table->string('hero_title')->nullable();
            $table->text('hero_subtitle')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_logo')->nullable();
            $table->string('hero_background_color')->default('#4F46E5');
            $table->string('hero_text_color')->default('#FFFFFF');
            
            // Features Section
            $table->json('features')->nullable(); // Array of features
            
            // About Section
            $table->string('about_title')->nullable();
            $table->text('about_content')->nullable();
            $table->string('about_image')->nullable();
            
            // Stats Section
            $table->json('stats')->nullable(); // Array of stats
            
            // Footer
            $table->string('footer_text')->nullable();
            $table->string('footer_background_color')->default('#1F2937');
            $table->string('footer_text_color')->default('#FFFFFF');
            
            // General Settings
            $table->string('primary_color')->default('#4F46E5');
            $table->string('secondary_color')->default('#10B981');
            $table->boolean('show_features')->default(true);
            $table->boolean('show_about')->default(true);
            $table->boolean('show_stats')->default(true);
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_page_settings');
    }
};
