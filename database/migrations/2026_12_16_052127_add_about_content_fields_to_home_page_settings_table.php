<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            // About Content
            $table->string('about_title')->nullable();
            $table->string('about_heading')->nullable();

            // Business Statistic
            $table->unsignedInteger('about_business_count')->default(8);
            $table->text('about_business_summary')->nullable();

            // Advantage One - Terpercaya
            $table->string('about_advantage_one_title')->nullable();
            $table->text('about_advantage_one_description')->nullable();

            // Advantage Two - Berorientasi Digital
            $table->string('about_advantage_two_title')->nullable();
            $table->text('about_advantage_two_description')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->dropColumn([
                'about_title',
                'about_heading',
                'about_business_count',
                'about_business_summary',
                'about_advantage_one_title',
                'about_advantage_one_description',
                'about_advantage_two_title',
                'about_advantage_two_description',
            ]);
        });
    }
};
