<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('customer_name', 160);
            $table->string('customer_phone', 30)->index();
            $table->text('delivery_address');
            $table->string('delivery_zone', 40)->index();
            $table->unsignedInteger('delivery_charge');
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('total');
            $table->string('payment_method', 30)->default('cod');
            $table->string('status', 30)->default('pending')->index();
            $table->text('notes')->nullable();
            $table->string('courier_name', 120)->nullable();
            $table->string('tracking_code', 120)->nullable();
            $table->json('items_snapshot');
            $table->timestamps();

            $table->index(['order_number', 'customer_phone']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
