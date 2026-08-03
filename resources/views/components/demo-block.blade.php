@props(['project'])

@php
    $links = collect($project->demo_links ?? [])->filter(fn ($l) => filled($l['url'] ?? null));
    $steps = collect($project->demo_steps ?? [])->filter();

    // The icon per platform; anything unrecognised falls back to a generic link.
    $icons = [
        'web' => 'external-link',
        'android' => 'download',
        'ios' => 'smartphone',
        'expo' => 'smartphone',
    ];
@endphp

@if ($links->isNotEmpty())
    <section class="rounded-2xl border-2 border-[#1a3c2a] bg-white p-7 md:p-9">
        <h2 class="text-2xl font-bold text-[#1a3c2a]">Try it yourself</h2>
        <p class="text-gray-600 mt-2">Don't take my word for it — open it and click through.</p>

        <div class="mt-6 flex flex-wrap gap-3">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" target="_blank" rel="noopener"
                   class="inline-flex items-center gap-2 bg-[#1a3c2a] text-white px-5 py-3 rounded-xl font-semibold hover:bg-[#2d5a3d] transition-colors">
                    <x-icon :name="$icons[$link['platform'] ?? 'web'] ?? 'external-link'" class="w-4 h-4" />
                    {{ $link['label'] }}
                </a>
            @endforeach
        </div>

        @if ($links->contains(fn ($l) => filled($l['note'] ?? null)))
            <ul class="mt-5 space-y-1.5">
                @foreach ($links->filter(fn ($l) => filled($l['note'] ?? null)) as $link)
                    <li class="text-sm text-gray-500 flex gap-2">
                        <span class="text-[#f5a623] font-bold shrink-0">·</span>
                        <span><span class="font-medium text-gray-700">{{ $link['label'] }}</span> — {{ $link['note'] }}</span>
                    </li>
                @endforeach
            </ul>
        @endif

        @if ($steps->isNotEmpty())
            <div class="mt-8 pt-7 border-t border-gray-200">
                <h3 class="font-bold text-[#1a3c2a]">What to look at</h3>
                <ol class="mt-4 space-y-3">
                    @foreach ($steps as $i => $step)
                        <li class="flex gap-3">
                            <span class="shrink-0 w-6 h-6 rounded-full bg-[#f5a623] text-[#1a3c2a] text-xs font-bold flex items-center justify-center mt-0.5">{{ $i + 1 }}</span>
                            <span class="text-gray-700 leading-relaxed">{{ $step }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        @endif
    </section>
@endif
