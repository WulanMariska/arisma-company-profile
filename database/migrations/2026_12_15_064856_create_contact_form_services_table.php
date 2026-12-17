<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_form_services', function (Blueprint $table) {
            $table->id();

            // Nama pilihan bidang layanan
            $table->string('name');

            // Urutan tampil di formulir publik
            $table->unsignedInteger('sort_order')->default(0);

            // Status pilihan layanan
            $table->boolean('is_active')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_form_services');
    }
};
