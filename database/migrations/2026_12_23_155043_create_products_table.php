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

            $table->foreignId('category_id')
                  ->constrained('categories')
                  ->restrictOnDelete();

            $table->string('name');

            $table->string('sku')->unique();

            $table->text('description')->nullable();

            $table->decimal('price', 10, 2);

            $table->decimal('discount_price', 10, 2)->nullable();

            $table->unsignedInteger('stock')->default(0);

            $table->unsignedInteger('min_stock_alert')->default(5);

            $table->string('image')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->index(['category_id', 'status']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};