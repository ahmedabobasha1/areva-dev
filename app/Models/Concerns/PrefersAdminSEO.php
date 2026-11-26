<?php

namespace App\Models\Concerns;

/**
 * ralphjsmit/laravel-seo prefers getDynamicSEOData() over the seo row (??).
 * Return null from dynamic fields when the Filament SEO tab already saved a value.
 */
trait PrefersAdminSEO
{
    protected function dynamicTitle(?string $fallback): ?string
    {
        return filled($this->seo?->title) ? null : $fallback;
    }

    protected function dynamicDescription(?string $fallback): ?string
    {
        return filled($this->seo?->description) ? null : $fallback;
    }

    protected function dynamicImage(?string $fallback): ?string
    {
        return filled($this->seo?->image) ? null : $fallback;
    }
}
