<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_process_steps', function (Blueprint $table) {
            $table->id();

            // Informasi tahapan proses kontak
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('icon')->nullable();

            // Pengaturan tampilan
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_process_steps');
    }
};