<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('error_pages', function (Blueprint $table) {
            $table->id();
            $table->json('title')->nullable();
            $table->json('message')->nullable();
            $table->json('home_button')->nullable();
            $table->json('contact_button')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('error_pages');
    }
};
