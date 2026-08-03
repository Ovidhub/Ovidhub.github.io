<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesUploads;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    use HandlesUploads;

    public function index()
    {
        return view('admin.projects.index', [
            'projects' => Project::ordered()->get(),
        ]);
    }

    public function create()
    {
        return view('admin.projects.form', [
            'project' => new Project(['color' => 'from-purple-500 to-pink-500', 'icon' => 'code', 'featured' => true, 'published' => true]),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['tags'] = $this->parseTags($request->input('tags'));
        $data['featured'] = $request->boolean('featured');
        $data['is_case_study'] = $request->boolean('is_case_study');
        $data['published'] = $request->boolean('published');
        $data['stack'] = $this->parseStack($request->input('stack'));
        $data['demo_links'] = $this->parseDemoLinks($request->input('demo_links'));
        $data['demo_steps'] = $this->parseLines($request->input('demo_steps'));
        $data['image'] = $this->storeUpload($request, 'image', 'projects');

        Project::create($data);

        return redirect()->route('admin.projects.index')->with('status', 'Project created.');
    }

    public function edit(Project $project)
    {
        return view('admin.projects.form', ['project' => $project]);
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validateData($request);
        $data['slug'] = $this->uniqueSlug($data['title'], $project->id);
        $data['tags'] = $this->parseTags($request->input('tags'));
        $data['featured'] = $request->boolean('featured');
        $data['is_case_study'] = $request->boolean('is_case_study');
        $data['published'] = $request->boolean('published');
        $data['stack'] = $this->parseStack($request->input('stack'));
        $data['demo_links'] = $this->parseDemoLinks($request->input('demo_links'));
        $data['demo_steps'] = $this->parseLines($request->input('demo_steps'));
        $data['image'] = $this->storeUpload($request, 'image', 'projects', $project->image);

        $project->update($data);

        return redirect()->route('admin.projects.index')->with('status', 'Project updated.');
    }

    public function destroy(Project $project)
    {
        $this->deleteUpload($project->image);
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Project deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:500'],
            'body' => ['nullable', 'string'],
            'role' => ['nullable', 'string', 'max:150'],
            'problem' => ['nullable', 'string'],
            'status' => ['nullable', 'string', 'max:100'],
            'status_detail' => ['nullable', 'string', 'max:500'],
            'stack' => ['nullable', 'string', 'max:2000'],
            'demo_links' => ['nullable', 'string', 'max:2000'],
            'demo_steps' => ['nullable', 'string', 'max:4000'],
            'icon' => ['required', 'string', 'max:50'],
            'color' => ['required', 'string', 'max:100'],
            'link' => ['nullable', 'string', 'max:255'],
            'github' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
        ]);
    }

    /**
     * Parse the grouped tech stack from one "Group: item, item" line per group.
     * Lines without a colon are kept as an unlabelled group.
     */
    private function parseStack(?string $stack): array
    {
        return collect(preg_split('/\r?\n/', (string) $stack))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->map(function ($line) {
                [$group, $items] = str_contains($line, ':')
                    ? array_map('trim', explode(':', $line, 2))
                    : ['', $line];

                return [
                    'group' => $group,
                    'items' => collect(explode(',', $items))
                        ->map(fn ($i) => trim($i))
                        ->filter()
                        ->values()
                        ->all(),
                ];
            })
            ->filter(fn ($group) => $group['items'] !== [])
            ->values()
            ->all();
    }

    /**
     * One demo link per line: "platform | label | url | note". A blank url is
     * kept so the row survives editing — the view filters those out.
     */
    private function parseDemoLinks(?string $links): array
    {
        return collect(preg_split('/\r?\n/', (string) $links))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->map(function ($line) {
                $parts = array_map('trim', explode('|', $line));

                return [
                    'platform' => $parts[0] ?? 'web',
                    'label' => $parts[1] ?? 'Open demo',
                    'url' => $parts[2] ?? '',
                    'note' => $parts[3] ?? '',
                ];
            })
            ->values()
            ->all();
    }

    private function parseLines(?string $value): array
    {
        return collect(preg_split('/\r?\n/', (string) $value))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();
    }

    private function parseTags(?string $tags): array
    {
        return collect(explode(',', (string) $tags))
            ->map(fn ($t) => trim($t))
            ->filter()
            ->values()
            ->all();
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (Project::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base . '-' . $i++;
        }

        return $slug;
    }
}
