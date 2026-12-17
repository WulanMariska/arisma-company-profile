<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_page_settings', function (Blueprint $table) {
            $table->string('hero_button')->nullable();
            $table->string('hero_link')->nullable();
            $table->string('hero_second_button')->nullable();
            $table->string('hero_second_link')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('service_page_settings', function (Blueprint $table) {
            $table->dropColumn([
                'hero_button',
                'hero_link',
                'hero_second_button',
                'hero_second_link',
            ]);
        });
    }
};
