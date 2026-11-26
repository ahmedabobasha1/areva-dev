<?php

namespace App\Models;

use App\Models\Concerns\HasSingleton;
use App\Models\Concerns\PrefersAdminSEO;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\Translatable\HasTranslations;

class ErrorPage extends Model
{
    use HasSEO;
    use HasSingleton;
    use HasTranslations;
    use PrefersAdminSEO;

    protected $fillable = [
        'title',
        'message',
        'home_button',
        'contact_button',
    ];

    public array $translatable = [
        'title',
        'message',
        'home_button',
        'contact_button',
    ];

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->dynamicTitle($this->title ?: '404'),
            description: $this->dynamicDescription($this->message),
        );
    }
}
