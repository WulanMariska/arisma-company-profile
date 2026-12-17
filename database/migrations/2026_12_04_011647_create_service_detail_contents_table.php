<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_detail_contents', function (Blueprint $table) {
            $table->id();

            // Relasi ke bidang usaha
            $table->foreignId('service_id')
                ->unique()
                ->constrained('services')
                ->cascadeOnDelete();

            // Informasi utama
            $table->string('content_title')->nullable();
            $table->text('content_description')->nullable();

            // Informasi komitmen
            $table->string('commitment_title')->nullable();
            $table->text('commitment_description')->nullable();

            // Informasi cakupan
            $table->string('coverage_title')->nullable();
            $table->text('coverage_description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_detail_contents');
    }
};