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
        // 1. Categories
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name_ta')->nullable()->after('name');
            $table->text('description_ta')->nullable()->after('description');
        });

        // 2. Products
        Schema::table('products', function (Blueprint $table) {
            $table->string('name_ta')->nullable()->after('name');
            $table->text('short_description_ta')->nullable()->after('short_description');
            $table->longText('description_ta')->nullable()->after('description');
            $table->text('ingredients_ta')->nullable()->after('ingredients');
            $table->string('meta_title_ta')->nullable()->after('meta_title');
            $table->text('meta_description_ta')->nullable()->after('meta_description');
        });

        // 3. Product Variants
        Schema::table('product_variants', function (Blueprint $table) {
            $table->string('label_ta')->nullable()->after('label');
        });

        // 4. Banners
        Schema::table('banners', function (Blueprint $table) {
            $table->string('title_ta')->nullable()->after('title');
            $table->text('subtitle_ta')->nullable()->after('subtitle');
            $table->string('button_text_ta')->nullable()->after('button_text');
        });

        // 5. Promo Sections
        Schema::table('promo_sections', function (Blueprint $table) {
            $table->string('title_ta')->nullable()->after('title');
            $table->string('subtitle_ta')->nullable()->after('subtitle');
        });

        // 6. Pages
        Schema::table('pages', function (Blueprint $table) {
            $table->string('title_ta')->nullable()->after('title');
            $table->longText('content_ta')->nullable()->after('content');
        });

        // 7. Coupons
        Schema::table('coupons', function (Blueprint $table) {
            $table->text('description')->nullable()->after('code');
            $table->text('description_ta')->nullable()->after('description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            $table->dropColumn(['description', 'description_ta']);
        });

        Schema::table('pages', function (Blueprint $table) {
            $table->dropColumn(['title_ta', 'content_ta']);
        });

        Schema::table('promo_sections', function (Blueprint $table) {
            $table->dropColumn(['title_ta', 'subtitle_ta']);
        });

        Schema::table('banners', function (Blueprint $table) {
            $table->dropColumn(['title_ta', 'subtitle_ta', 'button_text_ta']);
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropColumn(['label_ta']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn([
                'name_ta',
                'short_description_ta',
                'description_ta',
                'ingredients_ta',
                'meta_title_ta',
                'meta_description_ta',
            ]);
        });

        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn(['name_ta', 'description_ta']);
        });
    }
};
