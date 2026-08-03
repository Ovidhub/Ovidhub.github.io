@extends('layouts.app')

@section('title', $project->title . ' — ' . $settings->name)
@section('meta_description', \Illuminate\Support\Str::limit($project->description, 155))
@section('og_image', $project->image ?: ($settings->og_image ?: ''))

@push('jsonld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Projects', 'item' => route('projects.index')],
        ['@type' => 'ListItem', 'position' => 3, 'name' => $project->title, 'item' => route('projects.show', $project)],
    ],
], JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
    <section class="pt-36 pb-12 px-4 bg-[#1a3c2a]">
        <div class="max-w-4xl mx-auto">
            <nav class="text-sm text-gray-400 mb-6 flex items-center gap-2" aria-label="Breadcrumb">
                <a href="{{ route('projects.index') }}" class="hover:text-[#f5a623]">Projects</a>
                <x-icon name="chevron-right" class="w-4 h-4" />
                <span class="text-gray-300">{{ $project->title }}</span>
            </nav>

            @if ($project->is_case_study)
                <span class="text-[#f5a623] font-semibold text-sm uppercase tracking-wider">&mdash; Case Study</span>
            @endif

            <h1 class="text-4xl md:text-5xl font-bold text-white mt-2">{{ $project->title }}</h1>
            <p class="text-gray-300 mt-4 text-lg max-w-2xl">{{ $project->description }}</p>

            <div class="flex flex-wrap gap-2 mt-6">
                @foreach ($project->tags ?? [] as $tag)
                    <span class="bg-white/10 text-white px-3 py-1 rounded-full text-xs font-medium">{{ $tag }}</span>
                @endforeach
            </div>

            <div class="flex flex-wrap gap-4 mt-8">
                @if ($project->link && $project->link !== '#')
                    <a href="{{ $project->link }}" target="_blank" rel="noopener" class="bg-[#f5a623] text-[#1a3c2a] px-6 py-3 rounded-full font-semibold flex items-center gap-2 hover:brightness-95 transition">Visit Live Site <x-icon name="external-link" class="w-4 h-4" /></a>
                @endif
                @if ($project->github && $project->github !== '#')
                    <a href="{{ $project->github }}" target="_blank" rel="noopener" class="border-2 border-white/40 text-white px-6 py-3 rounded-full font-semibold flex items-center gap-2 hover:bg-white hover:text-[#1a3c2a] transition">View Code <x-icon name="code" class="w-4 h-4" /></a>
                @endif
            </div>
        </div>
    </section>

    {{-- Case studies skip the full-bleed cover: their image is a tall phone
         screenshot that would dwarf the page, and it already appears in the
         screenshots section below. --}}
    @if ($project->image && ! $project->is_case_study)
        <div class="px-4 -mt-2 bg-gray-50">
            <div class="max-w-4xl mx-auto -translate-y-8">
                <img src="{{ asset($project->image) }}" alt="{{ $project->title }}" class="w-full rounded-2xl shadow-2xl" loading="lazy">
            </div>
        </div>
    @endif

    @if ($project->is_case_study)
        {{-- Structured case-study layout --}}
        <div class="py-16 px-4 bg-gray-50">
            <div class="max-w-3xl mx-auto space-y-14">

                {{-- At a glance --}}
                <div class="grid sm:grid-cols-2 gap-6">
                    @if ($project->role)
                        <div class="bg-white rounded-2xl border border-gray-200 p-6">
                            <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">My role</h2>
                            <p class="text-[#1a3c2a] font-semibold mt-2 text-lg">{{ $project->role }}</p>
                        </div>
                    @endif

                    @if ($project->status)
                        <div class="bg-white rounded-2xl border border-gray-200 p-6">
                            <h2 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Status</h2>
                            <p class="text-[#1a3c2a] font-semibold mt-2 text-lg flex items-center gap-2">
                                <span class="w-2 h-2 rounded-full bg-[#f5a623]"></span>
                                {{ $project->status }}
                            </p>
                            @if ($project->status_detail)
                                <p class="text-gray-600 text-sm mt-2 leading-relaxed">{{ $project->status_detail }}</p>
                            @endif
                        </div>
                    @endif
                </div>

                <x-demo-block :project="$project" />

                {{-- The problem --}}
                @if ($project->problem)
                    <section>
                        <h2 class="text-2xl font-bold text-[#1a3c2a]">The problem</h2>
                        <div class="mt-4 space-y-5">
                            @foreach (preg_split('/\n\n+/', (string) $project->problem) as $paragraph)
                                @if (trim($paragraph) !== '')
                                    <p class="text-gray-700 leading-relaxed text-lg">{{ $paragraph }}</p>
                                @endif
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Stack --}}
                @if (filled($project->stack))
                    <section>
                        <h2 class="text-2xl font-bold text-[#1a3c2a]">Tech stack</h2>
                        <dl class="mt-6 divide-y divide-gray-200 border-t border-b border-gray-200">
                            @foreach ($project->stack as $group)
                                <div class="py-4 grid sm:grid-cols-[10rem_1fr] gap-2">
                                    <dt class="text-gray-500 font-medium">{{ $group['group'] ?? '' }}</dt>
                                    <dd class="flex flex-wrap gap-2">
                                        @foreach ($group['items'] ?? [] as $item)
                                            <span class="bg-[#1a3c2a]/5 text-[#1a3c2a] px-3 py-1 rounded-lg text-sm font-medium">{{ $item }}</span>
                                        @endforeach
                                    </dd>
                                </div>
                            @endforeach
                        </dl>
                    </section>
                @endif

                {{-- Extra narrative, if any --}}
                @if (filled($project->body))
                    <section>
                        <h2 class="text-2xl font-bold text-[#1a3c2a]">How it's built</h2>
                        <div class="mt-4 space-y-5">
                            @foreach (preg_split('/\n\n+/', (string) $project->body) as $paragraph)
                                @if (trim($paragraph) !== '')
                                    <p class="text-gray-700 leading-relaxed text-lg">{{ $paragraph }}</p>
                                @endif
                            @endforeach
                        </div>
                    </section>
                @endif

                {{-- Screenshots / demo --}}
                <section>
                    <h2 class="text-2xl font-bold text-[#1a3c2a]">Screenshots &amp; demo</h2>
                    @if (filled($project->screenshots))
                        {{-- Phone screenshots are tall, so they tile narrow and keep
                             their natural aspect. A lone one isn't stretched wide. --}}
                        <div class="mt-6 grid gap-x-6 gap-y-10 {{ count($project->screenshots) > 1 ? 'grid-cols-2 lg:grid-cols-3' : 'max-w-xs' }}">
                            @foreach ($project->screenshots as $shot)
                                <figure>
                                    <img src="{{ asset($shot['path']) }}" alt="{{ $shot['caption'] ?? $project->title }}" class="w-full rounded-xl border border-gray-200 shadow-sm" loading="lazy">
                                    @if (! empty($shot['caption']))
                                        <figcaption class="text-sm text-gray-500 mt-3 leading-relaxed">{{ $shot['caption'] }}</figcaption>
                                    @endif
                                </figure>
                            @endforeach
                        </div>
                    @else
                        {{-- CSS-only placeholder frames: no network cost, and they read as
                             deliberate rather than broken while the product is mid-build. --}}
                        <div class="mt-6 grid sm:grid-cols-2 gap-6">
                            @foreach (['Dashboard', 'Mobile app'] as $label)
                                <div class="aspect-[4/3] rounded-xl border-2 border-dashed border-gray-300 bg-white/60 flex flex-col items-center justify-center text-center px-6">
                                    <x-icon name="layout" class="w-8 h-8 text-gray-300" />
                                    <p class="text-gray-400 font-medium mt-3">{{ $label }}</p>
                                    <p class="text-gray-400 text-sm mt-1">Screens coming as the build progresses</p>
                                </div>
                            @endforeach
                        </div>
                        <p class="text-sm text-gray-500 mt-4">
                            Happy to walk through the current build live on a call.
                        </p>
                    @endif
                </section>
            </div>
        </div>

        <x-cta-band
            heading="Want something like this built?"
            subheading="Tell me what you're building and I'll tell you how I'd approach it — architecture, stack and a realistic timeline." />
    @else
        {{-- Standard project narrative --}}
        <article class="py-16 px-4 bg-gray-50">
            <div class="max-w-3xl mx-auto prose prose-lg">
                @forelse (preg_split('/\n\n+/', (string) $project->body) as $paragraph)
                    @if (trim($paragraph) !== '')
                        <p class="text-gray-700 leading-relaxed mb-6">{{ $paragraph }}</p>
                    @endif
                @empty
                @endforelse
            </div>
        </article>
    @endif

    @if ($related->isNotEmpty())
        <section class="py-20 px-4 bg-gray-50">
            <div class="max-w-6xl mx-auto">
                <h2 class="text-2xl font-bold text-[#1a3c2a] mb-8">More Projects</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($related as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection
