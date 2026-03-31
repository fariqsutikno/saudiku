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
        Schema::create('universities', function (Blueprint $table) {
            $table->id();

            $table->string('name');
            $table->string('slug')->unique();
            $table->string('city');
            $table->string('link_map')->nullable();
            $table->string('logo')->nullable();
            $table->text('description')->nullable();
            
            // Link Media Sosial & Web
            $table->string('website_url')->nullable();
            $table->string('instagram_url')->nullable();
            $table->string('twitter_url')->nullable();
            $table->string('ppmi_instagram_url')->nullable();
            
            // Status & Visibility
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            
            // Ranking
            $table->integer('global_rank')->nullable();
            $table->integer('country_rank')->nullable();
            $table->string('rank_source')->nullable();
            
            // Spesifikasi Kampus
            $table->enum('category', ['umum', 'agama', 'campuran'])->default('umum');
            $table->boolean('requires_mahram')->default(false);
            $table->boolean('has_language_program')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('universities');
    }
};
