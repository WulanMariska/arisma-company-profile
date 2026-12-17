<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            $table->string('vision_mission_image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('about_page_settings', function (Blueprint $table) {
            $table->dropColumn('vision_mission_image');
        });
    }
};
