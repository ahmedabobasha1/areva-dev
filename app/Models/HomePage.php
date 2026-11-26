<?php

namespace App\Models;

use App\Models\Concerns\HasSingleton;
use App\Models\Concerns\PrefersAdminSEO;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class HomePage extends Model implements HasMedia
{
    use HasSEO;
    use HasSingleton;
    use HasTranslations;
    use InteractsWithMedia;
    use PrefersAdminSEO;

    protected $fillable = [
        'hero_headline',
        'hero_subtext',
        'hero_body',
        'marquee_text',
        'story_label',
        'story_title',
        'story_person_name',
        'story_person_title',
        'story_body',
        'story_button_label',
        'values_years',
        'values_heading',
        'values_subtitle',
        'featured_subtitle',
        'featured_title',
        'awards_subtitle',
        'awards_title',
        'video_title',
        'video_url',
        'insights_label',
        'insights_title',
        'consult_eyebrow',
        'consult_label',
        'consult_title',
        'consult_body',
    ];

    public array $translatable = [
        'hero_headline',
        'hero_subtext',
        'hero_body',
        'marquee_text',
        'story_label',
        'story_title',
        'story_person_name',
        'story_person_title',
        'story_body',
        'story_button_label',
        'values_heading',
        'values_subtitle',
        'featured_subtitle',
        'featured_title',
        'awards_subtitle',
        'awards_title',
        'video_title',
        'insights_label',
        'insights_title',
        'consult_eyebrow',
        'consult_label',
        'consult_title',
        'consult_body',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('hero')->useDisk('public')->singleFile();
        $this->addMediaCollection('story')->useDisk('public')->singleFile();
        $this->addMediaCollection('awards')->useDisk('public')->singleFile();
        $this->addMediaCollection('video')->useDisk('public')->singleFile();
    }

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->dynamicTitle(strip_tags((string) ($this->hero_headline ?: config('app.name')))),
            description: $this->dynamicDescription($this->hero_body),
            image: $this->dynamicImage($this->getFirstMediaUrl('hero') ?: null),
        );
    }
}
