<?php

namespace Database\Seeders;

use App\Models\AboutPage;
use App\Models\Award;
use App\Models\CareerPage;
use App\Models\ContactPage;
use App\Models\ErrorPage;
use App\Models\Faq;
use App\Models\HomePage;
use App\Models\JobOpening;
use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Stat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Throwable;

class CmsSeeder extends Seeder
{
    public function run(): void
    {
        // Template assets can be multi‑megapixel; avoid sync GD OOMs during seed.
        ini_set('memory_limit', '512M');
        config(['media-library.queue_conversions_by_default' => true]);

        $site = $this->loadJson('site.json');
        $projects = $this->loadJson('projects.json');
        $posts = $this->loadJson('posts.json');

        $this->seedSettings($site['settings'] ?? []);
        $this->seedHome($site['home'] ?? []);
        $this->seedAbout($site['about'] ?? []);
        $this->seedCareer($site['career'] ?? []);
        $this->seedContact($site['contact'] ?? []);
        $this->seedError($site['error'] ?? []);
        $this->seedStats($site['stats'] ?? []);
        $this->seedAwards($site['awards'] ?? []);
        $this->seedFaqs($site['faqs'] ?? []);
        $this->seedJobs($site['jobs'] ?? []);
        $this->seedProjects($projects);
        $this->seedPosts($posts);
    }

    /**
     * @return array<string, mixed>
     */
    protected function loadJson(string $filename): array
    {
        $path = database_path('data/areva-live/'.$filename);

        if (! is_file($path)) {
            $this->command?->warn("Missing live data file: {$filename}");

            return [];
        }

        /** @var array<string, mixed> $data */
        $data = json_decode(File::get($path), true, flags: JSON_THROW_ON_ERROR);

        return $data;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function seedSettings(array $data): void
    {
        if ($data === []) {
            return;
        }

        $settings = SiteSetting::current();
        $settings->fill([
            'phone' => $data['phone'] ?? null,
            'whatsapp' => $data['whatsapp'] ?? null,
            'email' => $data['email'] ?? null,
            'map_embed_url' => $data['map_embed_url'] ?? null,
            'facebook' => $data['facebook'] ?? null,
            'instagram' => $data['instagram'] ?? null,
            'linkedin' => $data['linkedin'] ?? null,
            'youtube' => $data['youtube'] ?? null,
        ]);
        $this->applyTranslations($settings, $data, [
            'office_1_title',
            'office_1_address',
            'office_2_title',
            'office_2_address',
            'footer_cta',
            'copyright',
            'preloader_text',
        ]);
        $settings->save();

        $this->attachRemoteOrLocal($settings, 'logo', $data['logo'] ?? null);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function seedHome(array $data): void
    {
        if ($data === []) {
            return;
        }

        $home = HomePage::current();
        $home->values_years = $data['values_years'] ?? $home->values_years;
        $home->video_url = $data['video_url'] ?? $home->video_url;
        $this->applyTranslations($home, $data, [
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
        ]);
        $home->save();

        $this->attachRemoteOrLocal($home, 'hero', $data['hero_image'] ?? null);
        $this->attachRemoteOrLocal($home, 'story', $data['story_image'] ?? null);
        $this->attachRemoteOrLocal($home, 'awards', $data['awards_image'] ?? null);
        $this->attachRemoteOrLocal($home, 'video', $data['video_image'] ?? null);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function seedAbout(array $data): void
    {
        if ($data === []) {
            return;
        }

        $about = AboutPage::current();
        $about->values_years = $data['values_years'] ?? $about->values_years;
        $this->applyTranslations($about, $data, [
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
        ]);
        $about->save();

        $this->attachRemoteOrLocal($about, 'story', $data['story_image'] ?? null);
        $this->attachRemoteOrLocal($about, 'awards', $data['awards_image'] ?? null);
        $this->attachRemoteOrLocal($about, 'mission', $data['mission_image'] ?? null);
        $this->attachRemoteOrLocal($about, 'vision', $data['vision_image'] ?? null);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function seedCareer(array $data): void
    {
        if ($data === []) {
            return;
        }

        $career = CareerPage::current();
        $this->applyTranslations($career, $data, [
            'page_title',
            'intro_title',
            'intro_body',
            'form_title',
        ]);
        $career->save();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function seedContact(array $data): void
    {
        if ($data === []) {
            return;
        }

        $contact = ContactPage::current();
        $this->applyTranslations($contact, $data, [
            'page_title',
            'faq_title',
            'form_title',
            'form_body',
        ]);
        $contact->save();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    protected function seedError(array $data): void
    {
        if ($data === []) {
            return;
        }

        $error = ErrorPage::current();
        $this->applyTranslations($error, $data, [
            'title',
            'message',
            'home_button',
            'contact_button',
        ]);
        $error->save();
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function seedStats(array $rows): void
    {
        if ($rows === []) {
            return;
        }

        Stat::query()->delete();

        foreach ($rows as $i => $row) {
            Stat::create([
                'value' => $row['value'],
                'label' => $row['label'],
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function seedAwards(array $rows): void
    {
        if ($rows === []) {
            return;
        }

        Award::query()->delete();

        foreach ($rows as $i => $row) {
            Award::create([
                'year' => $row['year'],
                'description' => $row['description'],
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function seedFaqs(array $rows): void
    {
        if ($rows === []) {
            return;
        }

        Faq::query()->delete();

        $sortByPlacement = [];

        foreach ($rows as $row) {
            $placement = (string) ($row['placement'] ?? 'contact');
            $sort = $sortByPlacement[$placement] ?? 0;
            $sortByPlacement[$placement] = $sort + 1;

            Faq::create([
                'placement' => $placement,
                'question' => $row['question'],
                'answer' => $row['answer'],
                'is_active' => true,
                'sort_order' => $sort,
            ]);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function seedJobs(array $rows): void
    {
        if ($rows === []) {
            return;
        }

        JobOpening::query()->delete();

        foreach ($rows as $i => $row) {
            JobOpening::create([
                'title' => $row['title'],
                'department' => $row['department'] ?? null,
                'is_active' => true,
                'sort_order' => $i,
            ]);
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function seedProjects(array $rows): void
    {
        foreach ($rows as $i => $row) {
            $project = Project::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'title' => $row['title'],
                    'category' => $row['category'] ?? null,
                    'status_label' => $row['status_label'] ?? ['en' => 'Available', 'ar' => 'متاح'],
                    'excerpt' => $row['excerpt'] ?? null,
                    'body' => $row['body'] ?? null,
                    'meta' => $row['meta'] ?? [],
                    'benefits' => $row['benefits'] ?? [],
                    'is_featured' => (bool) ($row['is_featured'] ?? true),
                    'is_published' => true,
                    'sort_order' => $i,
                ]
            );

            $this->attachRemoteOrLocal($project, 'cover', $row['image'] ?? null);

            if (array_key_exists('gallery', $row)) {
                $project->clearMediaCollection('gallery');

                foreach ($row['gallery'] ?? [] as $galleryUrl) {
                    $this->attachRemoteOrLocal($project, 'gallery', $galleryUrl, replace: false);
                }
            }
        }
    }

    /**
     * @param  list<array<string, mixed>>  $rows
     */
    protected function seedPosts(array $rows): void
    {
        foreach ($rows as $i => $row) {
            $body = $row['body'] ?? null;

            if (is_array($body)) {
                $body = array_map(
                    fn ($value) => is_string($value) ? $this->upgradeWordPressUrlsInHtml($value) : $value,
                    $body
                );
            } elseif (is_string($body)) {
                $body = $this->upgradeWordPressUrlsInHtml($body);
            }

            $post = Post::query()->updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'title' => $row['title'],
                    'author' => $row['author'] ?? ['en' => 'Areva Team', 'ar' => 'فريق أريفا'],
                    'excerpt' => $row['excerpt'] ?? null,
                    'body' => $body,
                    'is_published' => true,
                    'published_at' => $row['date'] ?? now()->subDays($i),
                    'sort_order' => $i,
                ]
            );

            $this->attachRemoteOrLocal($post, 'featured', $row['image'] ?? null);
        }
    }

    /**
     * @param  array<string, mixed>  $data
     * @param  list<string>  $keys
     */
    protected function applyTranslations(Model $model, array $data, array $keys): void
    {
        foreach ($keys as $key) {
            if (! array_key_exists($key, $data)) {
                continue;
            }

            $value = $data[$key];

            if (is_array($value)) {
                foreach ($value as $locale => $translation) {
                    $model->setTranslation($key, (string) $locale, $translation);
                }

                continue;
            }

            $model->{$key} = $value;
        }
    }

    protected function attachRemoteOrLocal(
        HasMedia&Model $model,
        string $collection,
        ?string $source,
        bool $replace = true,
    ): void {
        if (! filled($source)) {
            return;
        }

        $originalSource = $source;

        if (str_starts_with($source, 'http://') || str_starts_with($source, 'https://')) {
            $source = $this->upgradeWordPressImageUrl($source);
        }

        if ($replace) {
            $existing = $model->getFirstMedia($collection);

            if ($existing && ! $this->shouldReplaceMedia($existing, $source, $originalSource)) {
                return;
            }

            if ($existing) {
                $existing->delete();
            }
        }

        if (! $replace) {
            $upgradedBasename = basename(parse_url($source, PHP_URL_PATH) ?: $source);

            foreach ($model->getMedia($collection) as $media) {
                $storedSource = (string) $media->getCustomProperty('source_url');
                $sameAsset = $storedSource === $source
                    || $storedSource === $originalSource
                    || $media->file_name === $upgradedBasename
                    || ($storedSource !== '' && $this->upgradeWordPressImageUrl($storedSource) === $source);

                if (! $sameAsset) {
                    continue;
                }

                if ($this->shouldReplaceMedia($media, $source, $originalSource)) {
                    $media->delete();

                    continue;
                }

                return;
            }
        }

        try {
            if (str_starts_with($source, 'local:')) {
                $path = base_path(substr($source, 6));
                $this->attachIfExists($model, $collection, $path);

                return;
            }

            if (is_file($source)) {
                $this->attachIfExists($model, $collection, $source);

                return;
            }

            if (str_starts_with($source, 'http://') || str_starts_with($source, 'https://')) {
                $this->attachFromRemoteUrl($model, $collection, $source, $originalSource);

                return;
            }

            $this->attachIfExists($model, $collection, public_path($source));
        } catch (Throwable $exception) {
            $this->command?->warn("Media skip [{$collection}]: {$source} ({$exception->getMessage()})");
        }
    }

    protected function attachFromRemoteUrl(
        HasMedia&Model $model,
        string $collection,
        string $source,
        ?string $fallbackSource = null,
    ): void {
        $candidates = array_values(array_unique(array_filter([
            $source,
            $fallbackSource && $fallbackSource !== $source ? $fallbackSource : null,
        ])));

        $response = null;
        $usedSource = $source;

        foreach ($candidates as $candidate) {
            $response = Http::withHeaders([
                'User-Agent' => 'Mozilla/5.0 (compatible; ArevaCmsSeeder/1.0)',
                'Accept' => 'image/avif,image/webp,image/apng,image/*,*/*;q=0.8',
            ])
                ->connectTimeout(10)
                ->timeout(90)
                ->get($this->encodeUrl($candidate));

            if ($response->successful()) {
                $usedSource = $candidate;

                break;
            }
        }

        if ($response === null || ! $response->successful()) {
            throw new \RuntimeException('HTTP '.($response?->status() ?? '0'));
        }

        $path = parse_url($usedSource, PHP_URL_PATH) ?: 'image.bin';
        $filename = basename($path) ?: 'image.bin';
        $tempPath = storage_path('app/seed-media/'.$filename);

        File::ensureDirectoryExists(dirname($tempPath));
        File::put($tempPath, $response->body());

        try {
            $model->addMedia($tempPath)
                ->usingFileName($filename)
                ->withCustomProperties([
                    'source_url' => $usedSource,
                    'quality_upgraded' => $usedSource !== ($fallbackSource ?? $usedSource),
                ])
                ->toMediaCollection($collection);
        } finally {
            if (is_file($tempPath)) {
                File::delete($tempPath);
            }
        }
    }

    /**
     * Prefer WordPress original uploads over resized/scaled derivatives.
     */
    protected function upgradeWordPressImageUrl(string $url): string
    {
        $url = html_entity_decode(trim($url), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $parts = parse_url($url);

        if ($parts === false || ! isset($parts['scheme'], $parts['host'], $parts['path'])) {
            return $url;
        }

        if (! str_contains($parts['path'], '/wp-content/uploads/')) {
            return $url;
        }

        $path = preg_replace('/-(\d{2,5})x(\d{2,5})(?=\.[a-z0-9]+$)/i', '', $parts['path']) ?? $parts['path'];
        $path = preg_replace('/-scaled(?:-\d+)?(?=\.[a-z0-9]+$)/i', '', $path) ?? $path;
        $query = isset($parts['query']) ? '?'.$parts['query'] : '';

        return $parts['scheme'].'://'.$parts['host'].$path.$query;
    }

    protected function upgradeWordPressUrlsInHtml(string $html): string
    {
        if ($html === '' || ! str_contains($html, 'wp-content/uploads')) {
            return $html;
        }

        return preg_replace_callback(
            '/(https?:\/\/areva\.com\.eg\/wp-content\/uploads\/[^\"\'\s,]+)/iu',
            fn (array $matches): string => $this->upgradeWordPressImageUrl($matches[1]),
            $html
        ) ?? $html;
    }

    protected function shouldReplaceMedia(
        Media $media,
        string $upgradedSource,
        string $originalSource,
    ): bool {
        $storedSource = (string) $media->getCustomProperty('source_url');
        $normalizedStored = $storedSource !== '' ? $storedSource : $media->file_name;

        if (in_array($upgradedSource, [$storedSource, $normalizedStored], true)
            || in_array($originalSource, [$storedSource, $normalizedStored], true)) {
            return false;
        }

        if ($storedSource === '') {
            return true;
        }

        // Prefer local template assets over previously downloaded remote copies.
        if (str_starts_with($upgradedSource, 'local:') || str_starts_with($originalSource, 'local:')) {
            return true;
        }

        if ($this->isLowQualityWordPressUrl($storedSource) || $this->isLowQualityWordPressUrl($media->file_name)) {
            return true;
        }

        if ($storedSource !== $upgradedSource && str_contains($upgradedSource, '/wp-content/uploads/')) {
            return true;
        }

        return false;
    }

    protected function isLowQualityWordPressUrl(string $value): bool
    {
        return (bool) preg_match('/-(\d{2,5})x(\d{2,5})(?=\.[a-z0-9]+)?/i', $value)
            || (bool) preg_match('/-scaled(?:-\d+)?(?=\.[a-z0-9]+)?/i', $value);
    }

    protected function attachIfExists(HasMedia&Model $model, string $collection, string $path): void
    {
        if (! is_file($path)) {
            $this->command?->warn("Local media missing [{$collection}]: {$path}");

            return;
        }

        if ($model->getFirstMedia($collection) && ! in_array($collection, ['gallery'], true)) {
            return;
        }

        $relative = str_starts_with($path, base_path())
            ? 'local:'.ltrim(substr($path, strlen(base_path())), DIRECTORY_SEPARATOR)
            : $path;

        $model->addMedia($path)
            ->preservingOriginal()
            ->usingFileName(basename($path))
            ->withCustomProperties(['source_url' => $relative])
            ->toMediaCollection($collection);
    }

    protected function encodeUrl(string $url): string
    {
        $parts = parse_url($url);

        if ($parts === false || ! isset($parts['scheme'], $parts['host'], $parts['path'])) {
            return $url;
        }

        $encodedPath = implode('/', array_map(
            rawurlencode(...),
            explode('/', $parts['path'])
        ));

        $query = isset($parts['query']) ? '?'.$parts['query'] : '';

        return $parts['scheme'].'://'.$parts['host'].$encodedPath.$query;
    }
}
