<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('homepage_sections', function (Blueprint $table) {
            $table->id();
            $table->string('key', 60)->unique();
            $table->string('type', 40)->default('carousel'); // carousel | benefit_cards | categories | promo_banner
            $table->string('collection_key', 60)->nullable();
            $table->string('badge_bn', 120)->nullable();
            $table->string('badge_en', 120)->nullable();
            $table->string('title_bn', 200);
            $table->string('title_en', 200);
            $table->string('subtitle_bn', 300)->nullable();
            $table->string('subtitle_en', 300)->nullable();
            $table->string('view_all_url', 255)->nullable();
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('navigation_links', function (Blueprint $table) {
            $table->id();
            $table->string('label_bn', 120);
            $table->string('label_en', 120);
            $table->string('url', 255);
            $table->string('location', 30)->default('header')->index(); // header | footer
            $table->unsignedInteger('sort_order')->default(0)->index();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('navigation_links');
        Schema::dropIfExists('homepage_sections');
    }
};
