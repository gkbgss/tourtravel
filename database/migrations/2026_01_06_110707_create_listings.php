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
    Schema::create('listings', function (Blueprint $table) {
        $table->id();

        // Basic info
        $table->string('name');
        $table->string('slug')->unique();

        // Location
        $table->string('continent')->nullable();
        $table->string('country')->nullable();
        $table->string('state')->nullable();
        $table->string('destination_region')->nullable();
        $table->string('departure_city')->nullable();

        // Category / Theme
        $table->string('theme')->nullable();
        $table->enum('tour_type', ['domestic', 'international'])->nullable();

        // Pricing
        $table->decimal('price', 10, 2);
        $table->decimal('compare_price', 10, 2)->nullable();
        $table->integer('discount')->nullable(); // percentage

        // Duration
        $table->integer('number_of_days')->nullable();
        $table->integer('number_of_nights')->nullable();
        $table->string('duration')->nullable();

        // Capacity
        $table->integer('max_persons')->nullable();

        // Images
        $table->string('main_image')->nullable();
        $table->json('images')->nullable();

        // Content
        $table->longText('description')->nullable();
        $table->longText('highlights')->nullable();
        $table->longText('inclusion')->nullable();
        $table->longText('exclusion')->nullable();
        $table->longText('policy')->nullable();
        $table->longText('cancellation_policy')->nullable();

        // Ratings
        $table->decimal('rating', 2, 1)->default(0.0);
        $table->integer('reviews_count')->default(0);

        // Citizen type
       // $table->enum('citizen_type', ['indian', 'foreigner', 'both'])->default('both');

        // SEO
        $table->string('meta_title')->nullable();
        $table->text('meta_description')->nullable();

        // Status & availability
        $table->boolean('is_available')->default(true);
        $table->boolean('status')->default(true);

        $table->timestamps();
    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
