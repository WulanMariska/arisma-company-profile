<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_page_settings', function (Blueprint $table) {
            $table->id();

            // Hero section
            $table->string('hero_title')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image')->nullable();
            $table->string('hero_button')->nullable();
            $table->string('hero_link')->nullable();
            $table->string('hero_second_button')->nullable();
            $table->string('hero_second_link')->nullable();

            // About section
            $table->text('about_summary')->nullable();
            $table->boolean('about_visible')->default(true);

            // Pengaturan tampilan section
            $table->boolean('services_visible')->default(true);
            $table->boolean('gallery_visible')->default(true);

            // Jumlah konten yang ditampilkan
            $table->unsignedInteger('service_count')->default(4);
            $table->unsignedInteger('gallery_count')->default(8);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_page_settings');
    }
};