<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('price_request_settings', function (Blueprint $table) {
            $table->id();
            $table->string('label')->default('PERMINTAAN HARGA');
            $table->string('title')->default('Butuh Penawaran untuk Layanan Ini?');
            $table->text('description')->nullable();
            $table->string('primary_button_text')->default('Hubungi Kami');
            $table->string('primary_button_link')->nullable();
            $table->string('secondary_button_text')->default('Isi Formulir Kontak');
            $table->string('secondary_button_link')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('price_request_settings');
    }
};
