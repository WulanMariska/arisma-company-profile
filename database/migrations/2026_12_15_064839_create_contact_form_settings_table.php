<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_form_settings', function (Blueprint $table) {
            $table->id();

            // Judul dan deskripsi formulir
            $table->string('form_title')->default('Kirim Pesan');
            $table->text('form_description')->nullable();

            // Nama lengkap
            $table->string('name_label')->default('Nama lengkap');
            $table->string('name_placeholder')->default('Nama Anda');

            // Email
            $table->string('email_label')->default('Email');
            $table->string('email_placeholder')->default('nama@email.com');

            // WhatsApp
            $table->string('whatsapp_label')->default('Nomor WhatsApp');
            $table->string('whatsapp_placeholder')->default('Nomor WhatsApp Anda');

            // Bidang layanan
            $table->string('service_label')->default('Bidang layanan');
            $table->string('service_placeholder')->default('Pilih bidang layanan');

            // Pesan
            $table->string('message_label')->default('Pesan');
            $table->text('message_placeholder')->nullable();

            // Tombol kirim
            $table->string('submit_button_text')->default('Kirim Pesan');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_form_settings');
    }
};
