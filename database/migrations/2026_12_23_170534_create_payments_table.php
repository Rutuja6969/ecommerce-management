<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {

            $table->id();

            $table->foreignId('order_id')
                  ->constrained('orders')
                  ->restrictOnDelete();

            $table->string('payment_reference')->unique();

            $table->enum('payment_method', [
                'cod',
                'mock_online'
            ]);

            $table->decimal('amount', 10, 2);

            $table->enum('status', [
                'pending',
                'successful',
                'failed',
                'refunded'
            ])->default('pending');

            $table->json('gateway_response')->nullable();

            $table->dateTime('paid_at')->nullable();

            $table->timestamps();

            $table->index(['order_id', 'status']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};