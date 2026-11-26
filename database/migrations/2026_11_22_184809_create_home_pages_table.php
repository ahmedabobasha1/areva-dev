<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('home_pages', function (Blueprint $table) {
            $table->id();
            $table->json('hero_headline')->nullable();
            $table->json('hero_subtext')->nullable();
            $table->json('hero_body')->nullable();
            $table->json('marquee_text')->nullable();
            $table->json('story_label')->nullable();
            $table->json('story_title')->nullable();
            $table->json('story_person_name')->nullable();
            $table->json('story_person_title')->nullable();
            $table->json('story_body')->nullable();
            $table->json('story_button_label')->nullable();
            $table->string('values_years')->nullable();
            $table->json('values_heading')->nullable();
            $table->json('values_subtitle')->nullable();
            $table->json('featured_subtitle')->nullable();
            $table->json('featured_title')->nullable();
            $table->json('awards_subtitle')->nullable();
            $table->json('awards_title')->nullable();
            $table->json('video_title')->nullable();
            $table->string('video_url')->nullable();
            $table->json('insights_label')->nullable();
            $table->json('insights_title')->nullable();
            $table->json('consult_eyebrow')->nullable();
            $table->json('consult_label')->nullable();
            $table->json('consult_title')->nullable();
            $table->json('consult_body')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('home_pages');
    }
};
