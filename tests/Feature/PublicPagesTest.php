<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_with_seeded_content(): void
    {
        Project::create(['title' => 'My Project', 'slug' => 'my-project', 'description' => 'A great project', 'featured' => true]);
        Testimonial::create(['name' => 'Jane Doe', 'role' => 'CEO', 'content' => 'Excellent work', 'rating' => 5, 'avatar' => 'JD']);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('My Project');
        $response->assertSee('Jane Doe');
        $response->assertSee('application/ld+json', false);
        $response->assertSee('og:title', false);
    }

    public function test_home_page_shows_positioning_and_process(): void
    {
        SiteSetting::current()->update([
            'positioning' => 'I build marketplace, fintech, and blockchain platforms.',
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('marketplace', false);
        $response->assertSee('blockchain', false);
        $response->assertSee('How I work');
        $response->assertSee('Scoping call');
        $response->assertSee('4–6 weeks', false);
    }

    public function test_home_page_features_case_studies_above_other_work(): void
    {
        Project::create([
            'title' => 'FarmBux',
            'slug' => 'farmbux',
            'description' => 'A marketplace',
            'is_case_study' => true,
            'sort_order' => 0,
        ]);
        Project::create([
            'title' => 'Some Client Site',
            'slug' => 'some-client-site',
            'description' => 'A site',
            'featured' => true,
            'sort_order' => 5,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Case studies');
        $response->assertSeeInOrder(['FarmBux', 'Other work', 'Some Client Site']);
    }

    public function test_case_study_page_renders_structured_sections(): void
    {
        Project::create([
            'title' => 'RiskLock AI',
            'slug' => 'risklock-ai',
            'description' => 'Risk enforcement',
            'is_case_study' => true,
            'role' => 'Architect and lead developer',
            'problem' => 'Risk mandates are agreements, not enforcement.',
            'status' => 'In active development',
            'status_detail' => 'Backend scaffold built.',
            'stack' => [['group' => 'Backend', 'items' => ['Python', 'FastAPI']]],
        ]);

        $response = $this->get('/projects/risklock-ai');

        $response->assertOk();
        $response->assertSee('Case Study', false);
        $response->assertSee('The problem');
        $response->assertSee('Risk mandates are agreements, not enforcement.');
        $response->assertSee('Architect and lead developer');
        $response->assertSee('In active development');
        $response->assertSee('Backend scaffold built.');
        $response->assertSee('FastAPI');
        // No screenshots yet — placeholder frames stand in.
        $response->assertSee('Screens coming as the build progresses');
    }

    public function test_demo_block_shows_only_links_that_have_a_url(): void
    {
        Project::create([
            'title' => 'Demo App',
            'slug' => 'demo-app',
            'description' => 'x',
            'is_case_study' => true,
            'demo_links' => [
                ['platform' => 'web', 'label' => 'Open the web demo', 'url' => 'https://demo.example.com', 'note' => 'No install'],
                ['platform' => 'android', 'label' => 'Download for Android', 'url' => '', 'note' => 'Not built yet'],
            ],
            'demo_steps' => ['Create a wallet', 'Reload to see the lock screen'],
        ]);

        $response = $this->get('/projects/demo-app');

        $response->assertOk();
        $response->assertSee('Try it yourself');
        $response->assertSee('https://demo.example.com', false);
        $response->assertSee('Reload to see the lock screen');
        // An unbuilt download must never render as a dead button.
        $response->assertDontSee('Download for Android');
    }

    public function test_demo_block_is_hidden_when_no_demo_exists(): void
    {
        Project::create([
            'title' => 'No Demo',
            'slug' => 'no-demo',
            'description' => 'x',
            'is_case_study' => true,
            'demo_links' => [
                ['platform' => 'web', 'label' => 'Open the web demo', 'url' => '', 'note' => ''],
            ],
            'demo_steps' => ['A step that has nothing to try'],
        ]);

        $this->get('/projects/no-demo')->assertOk()->assertDontSee('Try it yourself');
    }

    public function test_unpublished_project_is_hidden_everywhere(): void
    {
        Project::create([
            'title' => 'Secret Wallet',
            'slug' => 'secret-wallet',
            'description' => 'Not ready',
            'is_case_study' => true,
            'published' => false,
        ]);

        $this->get('/projects/secret-wallet')->assertNotFound();
        $this->get('/projects')->assertOk()->assertDontSee('Secret Wallet');
        $this->get('/')->assertOk()->assertDontSee('Secret Wallet');
        $this->get('/sitemap.xml')->assertOk()->assertDontSee('secret-wallet', false);
    }

    public function test_cta_falls_back_to_email_when_no_booking_url_is_set(): void
    {
        SiteSetting::current()->update(['email' => 'hire@example.com', 'cta_url' => null]);

        $this->get('/')->assertOk()->assertSee('mailto:hire@example.com', false);
    }

    public function test_cta_uses_booking_url_when_set(): void
    {
        SiteSetting::current()->update(['cta_url' => 'https://cal.com/daniel']);

        $this->get('/')->assertOk()->assertSee('https://cal.com/daniel', false);
    }

    public function test_projects_index_lists_projects(): void
    {
        Project::create(['title' => 'Alpha App', 'slug' => 'alpha-app', 'description' => 'desc']);

        $this->get('/projects')->assertOk()->assertSee('Alpha App');
    }

    public function test_project_detail_resolves_by_slug(): void
    {
        Project::create(['title' => 'Beta App', 'slug' => 'beta-app', 'description' => 'desc', 'body' => 'Full body text here']);

        $this->get('/projects/beta-app')->assertOk()->assertSee('Full body text here');
    }

    public function test_unknown_project_returns_404(): void
    {
        $this->get('/projects/does-not-exist')->assertNotFound();
    }

    public function test_published_post_is_visible_and_draft_is_not(): void
    {
        Post::create(['title' => 'Live Post', 'slug' => 'live-post', 'excerpt' => 'x', 'body' => 'Body', 'published_at' => now()->subDay()]);
        Post::create(['title' => 'Draft Post', 'slug' => 'draft-post', 'excerpt' => 'x', 'body' => 'Body', 'published_at' => null]);

        $this->get('/blog')->assertOk()->assertSee('Live Post')->assertDontSee('Draft Post');
        $this->get('/blog/live-post')->assertOk();
        $this->get('/blog/draft-post')->assertNotFound();
    }

    public function test_funnel_page_renders(): void
    {
        $this->get('/funnel')
            ->assertOk()
            ->assertSee('REIGNITE')
            ->assertSee('Stop drifting apart.')
            ->assertSee('MOST POPULAR');
    }

    public function test_sitemap_and_robots_respond(): void
    {
        Project::create(['title' => 'Sitemap Project', 'slug' => 'sitemap-project', 'description' => 'd']);

        $sitemap = $this->get('/sitemap.xml');
        $sitemap->assertOk();
        $sitemap->assertHeader('Content-Type', 'application/xml');
        $sitemap->assertSee('sitemap-project', false);

        $robots = $this->get('/robots.txt');
        $robots->assertOk();
        $robots->assertSee('Sitemap:', false);
    }
}
