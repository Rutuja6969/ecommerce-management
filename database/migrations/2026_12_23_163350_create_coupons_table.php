<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('coupons', function (Blueprint $table) {

            $table->id();

            $table->string('code')->unique();

            $table->enum('type', ['percentage', 'fixed']);

            $table->decimal('value', 10, 2);

            $table->decimal('min_cart_value', 10, 2)->default(0);

            $table->decimal('max_discount', 10, 2)->nullable();

            $table->unsignedInteger('max_usage')->nullable();

            $table->unsignedInteger('max_usage_per_user')->nullable();

            $table->dateTime('starts_at')->nullable();

            $table->dateTime('expires_at')->nullable();

            $table->boolean('status')->default(true);

            $table->timestamps();

            $table->index(['status', 'starts_at', 'expires_at']);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('coupons');
    }
};