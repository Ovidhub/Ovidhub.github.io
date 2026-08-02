<?php

namespace App\Console\Commands;

use App\Models\Post;
use App\Models\Project;
use Illuminate\Console\Command;
use Illuminate\Contracts\Http\Kernel as HttpKernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;

class ExportSite extends Command
{
    protected $signature = 'site:export
                            {--output= : Override the output directory}';

    protected $description = 'Render the public site to static HTML for hosting on a CDN';

    /**
     * Routes are matched against a bare host so that an APP_URL carrying a
     * subdirectory — GitHub Pages serves at /<repo>/ — still resolves. Generated
     * links come from forceRootUrl() instead, which does honour the subpath.
     */
    private const ROUTING_HOST = 'http://export.local';

    public function handle(HttpKernel $kernel): int
    {
        $output = $this->option('output') ?: config('export.output');
        $output = Str::startsWith($output, ['/', '\\']) || preg_match('/^[A-Za-z]:/', $output)
            ? $output
            : base_path($output);

        if (! Str::startsWith(config('app.url'), ['http://', 'https://'])) {
            $this->error('APP_URL must be an absolute URL — it becomes the canonical and Open Graph host.');

            return self::FAILURE;
        }

        // Views branch on this to drop anything needing a live backend.
        config(['export.static' => true]);

        // Every generated link, canonical and Open Graph URL hangs off this.
        // The scheme must be forced too: requests are built against a plain http
        // host for routing, and without this the output would downgrade every
        // absolute URL to http:// even when the site is served over TLS.
        URL::forceRootUrl(config('app.url'));
        URL::forceScheme(parse_url(config('app.url'), PHP_URL_SCHEME) ?: 'https');

        $this->info('Exporting to ' . $output);
        $this->line('Base URL: ' . config('app.url'));

        if (! config('export.form_endpoint')) {
            $this->warn('No CONTACT_FORM_ENDPOINT set — the contact form is replaced by direct contact links.');
        }

        File::ensureDirectoryExists($output);
        $this->cleanPreviousExport($output);

        $failed = 0;

        foreach ($this->urls() as $url) {
            $failed += $this->renderTo($kernel, $url, $output) ? 0 : 1;
        }

        $this->exportNotFoundPage($kernel, $output);
        $this->copyAssets($output);

        if ($failed > 0) {
            $this->error("{$failed} page(s) failed to render.");

            return self::FAILURE;
        }

        $this->newLine();
        $this->info('Export complete.');

        return self::SUCCESS;
    }

    /**
     * Every public URL worth shipping. Admin routes are deliberately absent —
     * there is no server to authenticate against once this is static.
     */
    private function urls(): array
    {
        $urls = ['/', '/projects', '/blog', '/funnel', '/sitemap.xml', '/robots.txt'];

        foreach (Project::published()->ordered()->pluck('slug') as $slug) {
            $urls[] = "/projects/{$slug}";
        }

        foreach (Post::published()->latestFirst()->pluck('slug') as $slug) {
            $urls[] = "/blog/{$slug}";
        }

        return $urls;
    }

    private function renderTo(HttpKernel $kernel, string $url, string $output): bool
    {
        $request = Request::create(self::ROUTING_HOST . $url, 'GET');
        $response = $kernel->handle($request);
        $status = $response->getStatusCode();

        if ($status !== 200) {
            $this->line("  <fg=red>{$status}</> {$url}");
            $kernel->terminate($request, $response);

            return false;
        }

        $path = $this->pathFor($url, $output);
        File::ensureDirectoryExists(dirname($path));
        File::put($path, $response->getContent());

        $this->line("  <fg=green>200</> {$url}");
        $kernel->terminate($request, $response);

        return true;
    }

    /**
     * Cloudflare Pages serves /projects/farmbux from projects/farmbux/index.html,
     * so extensionless URLs become directories. Anything already carrying an
     * extension (sitemap.xml, robots.txt) is written as that exact file.
     */
    private function pathFor(string $url, string $output): string
    {
        $trimmed = trim($url, '/');

        if ($trimmed === '') {
            return $output . '/index.html';
        }

        return str_contains(basename($trimmed), '.')
            ? "{$output}/{$trimmed}"
            : "{$output}/{$trimmed}/index.html";
    }

    private function exportNotFoundPage(HttpKernel $kernel, string $output): void
    {
        $request = Request::create(self::ROUTING_HOST . '/__not-found__', 'GET');
        $response = $kernel->handle($request);

        if ($response->getStatusCode() === 404) {
            File::put($output . '/404.html', $response->getContent());
            $this->line('  <fg=green>404</> /404.html');
        }

        $kernel->terminate($request, $response);
    }

    private function copyAssets(string $output): void
    {
        foreach (config('export.assets') as $asset) {
            $source = public_path($asset);

            if (File::isDirectory($source)) {
                File::copyDirectory($source, "{$output}/{$asset}");
                $this->line("  <fg=cyan>copied</> {$asset}/");
            } elseif (File::exists($source)) {
                File::copy($source, "{$output}/{$asset}");
                $this->line("  <fg=cyan>copied</> {$asset}");
            }
        }
    }

    /**
     * Remove generated output only. Keeps the directory itself so a bind-mounted
     * or symlinked dist/ survives.
     */
    private function cleanPreviousExport(string $output): void
    {
        foreach (File::directories($output) as $directory) {
            File::deleteDirectory($directory);
        }

        foreach (File::files($output) as $file) {
            File::delete($file->getPathname());
        }
    }
}
