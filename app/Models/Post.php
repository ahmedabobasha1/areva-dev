<?php

namespace App\Models;

use App\Models\Concerns\PrefersAdminSEO;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Post extends Model implements HasMedia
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
        'author',
        'is_published',
        'published_at',
        'sort_order',
    ];

    public array $translatable = [
        'title',
        'excerpt',
        'body',
        'author',
    ];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured')->useDisk('public')->singleFile();
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->where(function (Builder $q) {
                $q->whereNull('published_at')->orWhere('published_at', '<=', now());
            });
    }

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->dynamicTitle($this->title),
            description: $this->dynamicDescription($this->excerpt),
            image: $this->dynamicImage($this->getFirstMediaUrl('featured') ?: null),
        );
    }
}
