<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('slug', 180)->unique();
            $table->string('sku', 80)->unique();
            $table->string('name_bn', 255);
            $table->string('name_en', 255);
            $table->text('short_description_bn')->nullable();
            $table->text('short_description_en')->nullable();
            $table->longText('description_bn')->nullable();
            $table->longText('description_en')->nullable();
            $table->json('specifications')->nullable();
            $table->unsignedInteger('price');
            $table->unsignedInteger('old_price')->nullable();
            $table->unsignedInteger('sold_count')->default(0)->index();
            $table->unsignedInteger('stock_quantity')->default(0)->index();
            $table->decimal('rating_average', 3, 2)->default(0)->index();
            $table->unsignedInteger('reviews_count')->default(0);
            $table->string('primary_image', 255);
            $table->json('gallery_images')->nullable();
            $table->json('collections')->nullable();
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();

            $table->index(['category_id', 'is_active']);
            $table->index(['is_active', 'price']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
