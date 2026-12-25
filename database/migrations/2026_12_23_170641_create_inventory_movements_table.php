<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_movements', function (Blueprint $table) {

            $table->id();

            $table->foreignId('product_variant_id')
                  ->constrained('product_variants')
                  ->restrictOnDelete();

            $table->enum('movement_type', [
                'stock_in',
                'stock_out',
                'order',
                'cancellation',
                'return',
                'adjustment'
            ]);

            $table->unsignedInteger('quantity');

            $table->unsignedInteger('previous_stock');

            $table->unsignedInteger('new_stock');

            $table->string('reference_type')->nullable();

            $table->unsignedBigInteger('reference_id')->nullable();

            $table->text('remarks')->nullable();

            $table->foreignId('created_by')
                  ->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();

            $table->index(['product_variant_id', 'created_at']);

            $table->index(['reference_type', 'reference_id']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_movements');
    }
};