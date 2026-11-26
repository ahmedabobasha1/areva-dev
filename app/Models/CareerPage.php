<?php

namespace App\Models;

use App\Models\Concerns\HasSingleton;
use App\Models\Concerns\PrefersAdminSEO;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\Translatable\HasTranslations;

class CareerPage extends Model
{
    use HasSEO;
    use HasSingleton;
    use HasTranslations;
    use PrefersAdminSEO;

    protected $fillable = [
        'page_title',
        'intro_title',
        'intro_body',
        'form_title',
    ];

    public array $translatable = [
        'page_title',
        'intro_title',
        'intro_body',
        'form_title',
    ];

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->dynamicTitle($this->page_title ?: 'Career'),
            description: $this->dynamicDescription($this->intro_body),
        );
    }
}
