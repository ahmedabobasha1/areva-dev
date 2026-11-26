<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->nullable();
            $table->string('whatsapp')->nullable();
            $table->string('email')->nullable();
            $table->json('office_1_title')->nullable();
            $table->json('office_1_address')->nullable();
            $table->json('office_2_title')->nullable();
            $table->json('office_2_address')->nullable();
            $table->text('map_embed_url')->nullable();
            $table->json('footer_cta')->nullable();
            $table->json('copyright')->nullable();
            $table->string('facebook')->nullable();
            $table->string('instagram')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('youtube')->nullable();
            $table->string('company_profile_path')->nullable();
            $table->json('preloader_text')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
