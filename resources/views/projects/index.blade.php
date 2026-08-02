@extends('layouts.app')

@section('title', 'Case Studies & Work — ' . $settings->name)
@section('meta_description', 'Marketplace, fintech and blockchain platforms designed and built by ' . $settings->name . ', plus selected client work.')

@push('jsonld')
<script type="application/ld+json">
{!! json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'BreadcrumbList',
    'itemListElement' => [
        ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
        ['@type' => 'ListItem', 'position' => 2, 'name' => 'Projects', 'item' => route('projects.index')],
    ],
], JSON_UNESCAPED_SLASHES) !!}
</script>
@endpush

@section('content')
    <x-page-hero
        eyebrow="Selected Work"
        title='Case <span class="text-[#f5a623]">Studies</span>'
        subtitle="Platforms I've architected and built end to end — plus the client work that came before them." />

    @if ($caseStudies->isNotEmpty())
        <section class="pt-20 px-4 bg-gray-50">
            <div class="max-w-5xl mx-auto space-y-8">
                @foreach ($caseStudies as $i => $caseStudy)
                    <x-case-study-card :project="$caseStudy" :index="$i" />
                @endforeach
            </div>
        </section>
    @endif

    <section class="py-20 px-4 bg-gray-50">
        <div class="max-w-6xl mx-auto">
            @if ($projects->isEmpty())
                @if ($caseStudies->isEmpty())
                    <p class="text-center text-gray-500">No projects published yet.</p>
                @endif
            @else
                <h2 class="text-2xl font-bold text-[#1a3c2a] mb-8">Other work</h2>
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach ($projects as $project)
                        <x-project-card :project="$project" />
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <x-cta-band />
@endsection
