<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('about_pages', function (Blueprint $table) {
            $table->id();
            $table->json('page_title')->nullable();
            $table->json('story_label')->nullable();
            $table->json('story_title')->nullable();
            $table->json('story_person_name')->nullable();
            $table->json('story_person_title')->nullable();
            $table->json('story_body')->nullable();
            $table->json('mission_tag')->nullable();
            $table->json('mission_title')->nullable();
            $table->json('mission_body')->nullable();
            $table->json('vision_tag')->nullable();
            $table->json('vision_title')->nullable();
            $table->json('vision_body')->nullable();
            $table->json('values_heading')->nullable();
            $table->json('values_subtitle')->nullable();
            $table->string('values_years')->nullable();
            $table->json('awards_subtitle')->nullable();
            $table->json('awards_title')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('about_pages');
    }
};
