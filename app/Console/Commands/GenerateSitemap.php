<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    protected $signature = 'sitemap:generate';

    protected $description = 'Generate the public sitemap.xml with localized URLs';

    public function handle(): int
    {
        $sitemap = Sitemap::create();
        $locales = config('localization.supported', ['en', 'ar']);

        foreach ($locales as $locale) {
            $sitemap->add(Url::create(url("/{$locale}"))->setPriority(1.0));
            $sitemap->add(Url::create(url("/{$locale}/about")));
            $sitemap->add(Url::create(url("/{$locale}/projects")));
            $sitemap->add(Url::create(url("/{$locale}/media")));
            $sitemap->add(Url::create(url("/{$locale}/career")));
            $sitemap->add(Url::create(url("/{$locale}/contact")));
        }

        Project::published()->get()->each(function (Project $project) use ($sitemap, $locales) {
            foreach ($locales as $locale) {
                $sitemap->add(Url::create(url("/{$locale}/projects/{$project->slug}")));
            }
        });

        Post::published()->get()->each(function (Post $post) use ($sitemap, $locales) {
            foreach ($locales as $locale) {
                $sitemap->add(Url::create(url("/{$locale}/media/{$post->slug}")));
            }
        });

        $sitemap->writeToFile(public_path('sitemap.xml'));

        $this->info('Sitemap written to public/sitemap.xml');

        return self::SUCCESS;
    }
}
