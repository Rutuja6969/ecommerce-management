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

            $table->string('order_number')->unique();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->restrictOnDelete();

            $table->foreignId('address_id')
                  ->nullable()
                  ->constrained('addresses')
                  ->nullOnDelete();

            $table->foreignId('coupon_id')
                  ->nullable()
                  ->constrained('coupons')
                  ->nullOnDelete();

            // Address snapshot
            $table->string('recipient_name');
            $table->string('phone', 20);
            $table->string('address_line_1');
            $table->string('address_line_2')->nullable();
            $table->string('city');
            $table->string('state');
            $table->string('postal_code', 20);
            $table->string('country')->default('India');

            // Order amounts
            $table->decimal('subtotal', 10, 2);
            $table->decimal('discount_amount', 10, 2)->default(0);
            $table->decimal('delivery_charge', 10, 2)->default(0);
            $table->decimal('total_amount', 10, 2);

            // Order status
            $table->enum('order_status', [
                'pending',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled',
                'return_requested',
                'returned'
            ])->default('pending');

            // Payment details
            $table->enum('payment_method', [
                'cod',
                'mock_online'
            ])->default('cod');

            $table->enum('payment_status', [
                'pending',
                'successful',
                'failed',
                'refunded'
            ])->default('pending');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['user_id', 'order_status']);
            $table->index(['payment_status', 'created_at']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};