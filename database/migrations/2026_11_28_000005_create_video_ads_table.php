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
        Schema::create('video_ads', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('title_ta')->nullable();
            $table->text('subtitle')->nullable();
            $table->text('subtitle_ta')->nullable();
            $table->string('badge_text', 100)->nullable();
            $table->string('badge_text_ta', 100)->nullable();
            
            // media_type: 'video' or 'gif'
            $table->string('media_type', 20)->default('video');
            $table->string('media_path', 500)->nullable();
            $table->string('external_url', 500)->nullable();
            $table->string('poster_path', 500)->nullable();
            
            // Call to action button
            $table->string('button_text', 100)->nullable()->default('Shop Now');
            $table->string('button_text_ta', 100)->nullable()->default('இப்போதே வாங்குங்கள்');
            $table->string('button_link', 500)->nullable()->default('/products');
            
            // Placement: 'home_featured', 'floating_corner', 'both'
            $table->string('placement', 50)->default('home_featured');
            
            // Playback controls
            $table->boolean('is_muted')->default(true);
            $table->boolean('is_loop')->default(true);
            $table->boolean('is_autoplay')->default(true);
            
            $table->integer('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('video_ads');
    }
};
