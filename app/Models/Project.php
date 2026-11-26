<?php

namespace App\Models;

use App\Models\Concerns\PrefersAdminSEO;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Translatable\HasTranslations;

class Project extends Model implements HasMedia
{
    use HasSEO;
    use HasTranslations;
    use InteractsWithMedia;
    use PrefersAdminSEO;

    protected $fillable = [
        'title',
        'slug',
        'excerpt',
        'body',
        'category',
        'status_label',
        'meta',
        'benefits',
        'is_featured',
        'is_published',
        'sort_order',
    ];

    public array $translatable = [
        'title',
        'excerpt',
        'body',
        'category',
        'status_label',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
            'benefits' => 'array',
            'is_featured' => 'boolean',
            'is_published' => 'boolean',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('cover')->useDisk('public')->singleFile();
        $this->addMediaCollection('gallery')->useDisk('public');
    }

    public function registerMediaConversions(?Media $media = null): void
    {
        $this->addMediaConversion('thumb')->width(600)->height(400)->queued();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->dynamicTitle($this->title),
            description: $this->dynamicDescription($this->excerpt),
            image: $this->dynamicImage($this->getFirstMediaUrl('cover') ?: null),
        );
    }
}
