<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\Post;
use App\Models\Project;
use Database\Seeders\CmsSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FrontSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CmsSeeder::class);
    }

    public function test_root_redirects_to_default_locale(): void
    {
        $this->get('/')->assertRedirect('/en');
    }

    public function test_localized_home_pages_render(): void
    {
        $this->get('/en')->assertOk();
        $this->get('/ar')->assertOk()->assertSee('dir="rtl"', false);
    }

    public function test_core_pages_render(): void
    {
        foreach (['about', 'projects', 'media', 'career', 'contact'] as $page) {
            $this->get("/en/{$page}")->assertOk();
            $this->get("/ar/{$page}")->assertOk();
        }
    }

    public function test_project_and_post_show_pages(): void
    {
        $project = Project::query()->firstOrFail();
        $post = Post::query()->firstOrFail();

        $this->get('/en/projects/'.$project->slug)->assertOk()->assertSee($project->getTranslation('title', 'en'));
        $this->get('/en/media/'.$post->slug)->assertOk()->assertSee($post->getTranslation('title', 'en'));

        $this->get('/en/projects/'.$project->slug)
            ->assertSee('Prime location')
            ->assertSee('Discover thoughtfully designed spaces', false)
            ->assertSee(route('leads.store', 'en'), false);
        $this->get('/en/media/'.$post->slug)->assertSee('Latest perspectives from our development team.', false);
    }

    public function test_lead_form_submits(): void
    {
        $this->post('/en/leads', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '01000000000',
            'message' => 'Hello',
            'source' => 'contact',
        ])->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'email' => 'test@example.com',
            'source' => 'contact',
        ]);

        $this->assertSame(1, Lead::query()->count());
    }

    public function test_home_page_renders_cms_content_and_localized_links(): void
    {
        $project = Project::query()->firstOrFail();

        $this->get('/en')
            ->assertOk()
            ->assertSee('class="text-1"', false)
            ->assertSee('Future with', false)
            ->assertSee('/en/projects/'.$project->slug, false)
            ->assertSee(route('leads.store', 'en'), false);

        $this->get('/ar')->assertOk()->assertSee('class="text-1"', false);
    }

    public function test_contact_page_lists_faqs_and_lead_form(): void
    {
        $this->get('/en/contact')
            ->assertOk()
            ->assertSee('How can I book a unit?')
            ->assertSee(route('leads.store', 'en'), false);
    }

    public function test_career_page_lists_jobs_and_application_form(): void
    {
        $this->get('/en/career')
            ->assertOk()
            ->assertSee('Sales Consultant')
            ->assertSee(route('job-applications.store', 'en'), false);
    }

    public function test_unknown_page_renders_cms_error_page(): void
    {
        $this->get('/en/does-not-exist')
            ->assertNotFound()
            ->assertSee('The page you are looking for could not be found.');
    }
}
