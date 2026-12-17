<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('service_detail_contents', function (Blueprint $table) {
            // Hero title
            $table->unsignedSmallInteger('hero_title_size')->default(48);
            $table->string('hero_title_alignment', 20)->default('left');
            $table->string('hero_title_color', 7)->default('#FFFFFF');
            $table->string('hero_title_accent_color', 7)->default('#18366F');

            // Hero description
            $table->unsignedSmallInteger('hero_description_size')->default(16);
            $table->string('hero_description_alignment', 20)->default('left');
            $table->string('hero_description_color', 7)->default('#FFFFFF');

            // Content heading
            $table->unsignedSmallInteger('content_title_size')->default(20);
            $table->string('content_title_alignment', 20)->default('left');
            $table->string('content_title_color', 7)->default('#111827');

            // Content description
            $table->unsignedSmallInteger('content_text_size')->default(14);
            $table->string('content_text_alignment', 20)->default('justify');
            $table->string('content_text_color', 7)->default('#4B5563');

            // Commitment
            $table->unsignedSmallInteger('commitment_title_size')->default(16);
            $table->string('commitment_title_alignment', 20)->default('left');
            $table->string('commitment_title_color', 7)->default('#111827');

            $table->unsignedSmallInteger('commitment_text_size')->default(14);
            $table->string('commitment_text_alignment', 20)->default('left');
            $table->string('commitment_text_color', 7)->default('#4B5563');

            // Coverage
            $table->unsignedSmallInteger('coverage_title_size')->default(20);
            $table->string('coverage_title_alignment', 20)->default('left');
            $table->string('coverage_title_color', 7)->default('#18366F');

            $table->unsignedSmallInteger('coverage_subtitle_size')->default(12);
            $table->string('coverage_subtitle_alignment', 20)->default('left');
            $table->string('coverage_subtitle_color', 7)->default('#6B7280');

            // Six coverage cards
            $table->unsignedSmallInteger('card_text_size')->default(12);
            $table->string('card_text_alignment', 20)->default('left');
            $table->string('card_text_color', 7)->default('#374151');
        });
    }

    public function down(): void
    {
        Schema::table('service_detail_contents', function (Blueprint $table) {
            $table->dropColumn([
                'hero_title_size',
                'hero_title_alignment',
                'hero_title_color',
                'hero_title_accent_color',
                'hero_description_size',
                'hero_description_alignment',
                'hero_description_color',
                'content_title_size',
                'content_title_alignment',
                'content_title_color',
                'content_text_size',
                'content_text_alignment',
                'content_text_color',
                'commitment_title_size',
                'commitment_title_alignment',
                'commitment_title_color',
                'commitment_text_size',
                'commitment_text_alignment',
                'commitment_text_color',
                'coverage_title_size',
                'coverage_title_alignment',
                'coverage_title_color',
                'coverage_subtitle_size',
                'coverage_subtitle_alignment',
                'coverage_subtitle_color',
                'card_text_size',
                'card_text_alignment',
                'card_text_color',
            ]);
        });
    }
};
