@props([
    'heading' => 'Building something with moving parts?',
    'subheading' => 'A 30-minute call to pressure-test the idea. You leave with a written scope whether we work together or not.',
    'tone' => 'dark',
])

@php
    $dark = $tone === 'dark';
@endphp

<section class="px-4 py-16 {{ $dark ? 'bg-[#1a3c2a]' : 'bg-white' }}">
    <div class="max-w-3xl mx-auto text-center">
        <h2 class="text-3xl md:text-4xl font-bold {{ $dark ? 'text-white' : 'text-[#1a3c2a]' }}">{{ $heading }}</h2>
        <p class="mt-4 text-lg {{ $dark ? 'text-gray-300' : 'text-gray-600' }}">{{ $subheading }}</p>

        <a href="{{ $settings->cta_href }}"
           class="mt-8 inline-flex items-center gap-3 bg-[#f5a623] text-[#1a3c2a] px-8 py-4 rounded-full font-semibold text-lg hover:brightness-95 transition">
            {{ $settings->cta_text }}
            <span class="bg-[#1a3c2a] rounded-full p-1">
                <x-icon name="arrow-right" class="w-4 h-4 text-[#f5a623]" />
            </span>
        </a>

        <p class="mt-4 text-sm {{ $dark ? 'text-gray-400' : 'text-gray-500' }}">
            Usually replies within a day &middot; {{ $settings->location }}
        </p>
    </div>
</section>
