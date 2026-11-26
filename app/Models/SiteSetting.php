<?php

namespace App\Models;

use App\Models\Concerns\HasSingleton;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class SiteSetting extends Model implements HasMedia
{
    use HasSingleton;
    use HasTranslations;
    use InteractsWithMedia;

    protected $fillable = [
        'phone',
        'whatsapp',
        'email',
        'office_1_title',
        'office_1_address',
        'office_2_title',
        'office_2_address',
        'map_embed_url',
        'footer_cta',
        'copyright',
        'facebook',
        'instagram',
        'linkedin',
        'youtube',
        'company_profile_path',
        'preloader_text',
    ];

    public array $translatable = [
        'office_1_title',
        'office_1_address',
        'office_2_title',
        'office_2_address',
        'footer_cta',
        'copyright',
        'preloader_text',
    ];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('logo')->useDisk('public')->singleFile();
        $this->addMediaCollection('logo_dark')->useDisk('public')->singleFile();
        $this->addMediaCollection('favicon')->useDisk('public')->singleFile();
    }

    public function logoUrl(): string
    {
        return $this->getFirstMediaUrl('logo') ?: asset('assets/img/logo/logo-white.webp');
    }
}
