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
        Schema::create('offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->string('title');
            $table->string('title_ta')->nullable();
            $table->string('badge_text')->nullable();
            $table->string('badge_text_ta')->nullable();
            $table->enum('type', ['percentage', 'fixed'])->default('percentage');
            $table->decimal('discount_value', 10, 2); // e.g. 20.00 for 20% or 100.00 for ₹100
            $table->decimal('original_price', 10, 2)->nullable();
            $table->decimal('calculated_discount', 10, 2)->nullable();
            $table->decimal('offer_price', 10, 2)->nullable();
            $table->json('original_variant_prices')->nullable();
            $table->string('banner_image')->nullable();
            $table->text('description')->nullable();
            $table->text('description_ta')->nullable();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offers');
    }
};
