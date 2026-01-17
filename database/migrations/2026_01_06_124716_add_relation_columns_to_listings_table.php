<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('listings', function (Blueprint $table) {

            $table->unsignedBigInteger('category_id')->nullable()->after('slug');
            $table->unsignedBigInteger('continent_id')->nullable()->after('category_id');
            $table->unsignedBigInteger('theme_id')->nullable()->after('continent_id');
            $table->unsignedBigInteger('country_id')->nullable()->after('theme_id');
            $table->unsignedBigInteger('sub_theme_id')->nullable()->after('country_id');
            
        });
    }

    public function down(): void
    {
        Schema::table('listings', function (Blueprint $table) {

            $table->dropColumn([
                'category_id',
                'continent_id',
                'theme_id',
                'country_id',
            ]);

        });
    }
};
