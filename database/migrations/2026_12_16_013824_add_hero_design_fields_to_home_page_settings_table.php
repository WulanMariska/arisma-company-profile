<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->string('hero_category')->nullable();

            $table->unsignedInteger('hero_title_size')->default(64);
            $table->string('hero_title_alignment', 20)->default('left');
            $table->string('hero_title_color', 7)->default('#FFFFFF');
            $table->string('hero_title_accent_color', 7)->default('#F5C518');
            $table->json('hero_title_color_segments')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('home_page_settings', function (Blueprint $table) {
            $table->dropColumn([
                'hero_category',
                'hero_title_size',
                'hero_title_alignment',
                'hero_title_color',
                'hero_title_accent_color',
                'hero_title_color_segments',
            ]);
        });
    }
};
