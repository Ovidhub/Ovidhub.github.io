<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class ExportSiteTest extends TestCase
{
    use RefreshDatabase;

    private string $output;

    protected function setUp(): void
    {
        parent::setUp();

        $this->output = storage_path('framework/testing/export-' . uniqid());
    }

    protected function tearDown(): void
    {
        File::deleteDirectory($this->output);

        parent::tearDown();
    }

    public function test_it_exports_published_pages_as_static_html(): void
    {
        Project::create([
            'title' => 'FarmBux',
            'slug' => 'farmbux',
            'description' => 'A marketplace',
            'is_case_study' => true,
        ]);
        Post::create([
            'title' => 'Live Post',
            'slug' => 'live-post',
            'excerpt' => 'x',
            'body' => 'Body',
            'published_at' => now()->subDay(),
        ]);

        $this->artisan('site:export', ['--output' => $this->output])->assertSuccessful();

        // Extensionless URLs become directories so /projects/farmbux resolves.
        $this->assertFileExists($this->output . '/index.html');
        $this->assertFileExists($this->output . '/projects/index.html');
        $this->assertFileExists($this->output . '/projects/farmbux/index.html');
        $this->assertFileExists($this->output . '/blog/live-post/index.html');
        $this->assertFileExists($this->output . '/sitemap.xml');
        $this->assertFileExists($this->output . '/robots.txt');
        $this->assertFileExists($this->output . '/404.html');

        $this->assertStringContainsString('FarmBux', File::get($this->output . '/projects/farmbux/index.html'));
    }

    public function test_it_never_exports_unpublished_work(): void
    {
        Project::create([
            'title' => 'Secret Wallet',
            'slug' => 'secret-wallet',
            'description' => 'Not ready',
            'published' => false,
        ]);
        Post::create([
            'title' => 'Draft Post',
            'slug' => 'draft-post',
            'excerpt' => 'x',
            'body' => 'Body',
            'published_at' => null,
        ]);

        $this->artisan('site:export', ['--output' => $this->output])->assertSuccessful();

        $this->assertFileDoesNotExist($this->output . '/projects/secret-wallet/index.html');
        $this->assertFileDoesNotExist($this->output . '/blog/draft-post/index.html');
        $this->assertStringNotContainsString('Secret Wallet', File::get($this->output . '/index.html'));
    }

    public function test_it_drops_the_contact_form_when_no_endpoint_is_configured(): void
    {
        config(['export.form_endpoint' => null]);

        $this->artisan('site:export', ['--output' => $this->output])->assertSuccessful();

        $home = File::get($this->output . '/index.html');

        // A form posting to a dead Laravel route would silently swallow enquiries.
        $this->assertStringNotContainsString('name="csrf-token"', $home);
        $this->assertStringNotContainsString('/contact"', $home);
        $this->assertStringContainsString('Start a conversation', $home);
    }

    /**
     * GitHub Pages serves a project repo from /<repo>/, so generated links must
     * carry the subdirectory — and must not downgrade to http:// on the way.
     */
    public function test_it_honours_a_base_url_with_a_subdirectory(): void
    {
        config(['app.url' => 'https://ovidhub.github.io/portfolio']);

        $this->artisan('site:export', ['--output' => $this->output])->assertSuccessful();

        $home = File::get($this->output . '/index.html');

        $this->assertStringContainsString('href="https://ovidhub.github.io/portfolio/build/', $home);
        $this->assertStringContainsString('<link rel="canonical" href="https://ovidhub.github.io/portfolio"', $home);
        $this->assertStringNotContainsString('http://ovidhub.github.io', $home);
    }

    public function test_it_points_the_form_at_a_configured_endpoint(): void
    {
        config(['export.form_endpoint' => 'https://formspree.io/f/abc123']);

        $this->artisan('site:export', ['--output' => $this->output])->assertSuccessful();

        $this->assertStringContainsString(
            'action="https://formspree.io/f/abc123"',
            File::get($this->output . '/index.html'),
        );
    }
}
