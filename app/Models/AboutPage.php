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

class AboutPage extends Model implements HasMedia
{
    use HasSEO;
    use HasSingleton;
    use HasTranslations;
    use InteractsWithMedia;
    use PrefersAdminSEO;

    protected $fillable = [
        'page_title',
        'story_label',
        'story_title',
        'story_person_name',
        'story_person_title',
        'story_body',
        'mission_tag',
        'mission_title',
        'mission_body',
        'vision_tag',
        'vision_title',
        'vision_body',
        'values_heading',
        'values_subtitle',
        'values_years',
        'awards_subtitle',
        'awards_title',
    ];

    public array $translatable = [
        'page_title',
        'story_label',
        'story_title',
        'story_person_name',
        'story_person_title',
        'story_body',
        'mission_tag',
        'mission_title',
        'mission_body',
        'vision_tag',
        'vision_title',
        'vision_body',
        'values_heading',
        'values_subtitle',
        'awards_subtitle',
        'awards_title',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('story')->useDisk('public')->singleFile();
        $this->addMediaCollection('mission')->useDisk('public')->singleFile();
        $this->addMediaCollection('vision')->useDisk('public')->singleFile();
        $this->addMediaCollection('awards')->useDisk('public')->singleFile();
    }

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->dynamicTitle($this->page_title ?: 'About Us'),
            description: $this->dynamicDescription($this->story_body),
        );
    }
}
