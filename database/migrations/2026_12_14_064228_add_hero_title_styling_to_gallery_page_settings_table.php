<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('gallery_page_settings', function (Blueprint $table) {
            $table->unsignedInteger('hero_title_size')->default(48);
            $table->string('hero_title_alignment')->default('left');
            $table->string('hero_title_color', 20)->default('#FFFFFF');
            $table->string('hero_title_accent_color', 20)->default('#18366F');
            $table->json('hero_title_color_segments')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('gallery_page_settings', function (Blueprint $table) {
            $table->dropColumn([
                'hero_title_size',
                'hero_title_alignment',
                'hero_title_color',
                'hero_title_accent_color',
                'hero_title_color_segments',
            ]);
        });
    }
};
