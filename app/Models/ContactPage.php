<?php

namespace App\Models;

use App\Models\Concerns\HasSingleton;
use App\Models\Concerns\PrefersAdminSEO;
use Illuminate\Database\Eloquent\Model;
use RalphJSmit\Laravel\SEO\Support\HasSEO;
use RalphJSmit\Laravel\SEO\Support\SEOData;
use Spatie\Translatable\HasTranslations;

class ContactPage extends Model
{
    use HasSEO;
    use HasSingleton;
    use HasTranslations;
    use PrefersAdminSEO;

    protected $fillable = [
        'page_title',
        'faq_title',
        'form_title',
        'form_body',
    ];

    public array $translatable = [
        'page_title',
        'faq_title',
        'form_title',
        'form_body',
    ];

    public function getDynamicSEOData(): SEOData
    {
        return new SEOData(
            title: $this->dynamicTitle($this->page_title ?: 'Contact Us'),
            description: $this->dynamicDescription($this->form_body),
        );
    }
}
