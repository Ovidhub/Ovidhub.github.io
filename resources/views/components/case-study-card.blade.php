@props(['project', 'index' => 0])

<article data-reveal class="bg-white rounded-2xl border border-gray-200 overflow-hidden hover:border-[#f5a623] hover:shadow-xl transition-all">
    <div class="grid md:grid-cols-[1.15fr_1fr]">
        {{-- Content --}}
        <div class="p-7 md:p-9 flex flex-col">
            <div class="flex items-center gap-3 flex-wrap">
                <span class="text-[#f5a623] font-mono text-sm font-semibold">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                @if ($project->status)
                    <span class="inline-flex items-center gap-1.5 bg-[#1a3c2a]/5 text-[#1a3c2a] px-3 py-1 rounded-full text-xs font-semibold">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#f5a623]"></span>
                        {{ $project->status }}
                    </span>
                @endif
            </div>

            <h3 class="text-2xl md:text-3xl font-bold text-[#1a3c2a] mt-3">
                <a href="{{ route('projects.show', $project) }}" class="hover:text-[#f5a623] transition-colors">{{ $project->title }}</a>
            </h3>

            @if ($project->role)
                <p class="text-sm font-semibold text-gray-500 mt-2">{{ $project->role }}</p>
            @endif

            <p class="text-gray-600 mt-4 leading-relaxed flex-1">{{ $project->description }}</p>

            @if (filled($project->stack))
                <dl class="mt-6 space-y-2">
                    @foreach ($project->stack as $group)
                        <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1 text-sm">
                            <dt class="text-gray-400 font-medium min-w-[6.5rem]">{{ $group['group'] ?? '' }}</dt>
                            <dd class="text-[#1a3c2a] font-medium">{{ implode(' · ', $group['items'] ?? []) }}</dd>
                        </div>
                    @endforeach
                </dl>
            @endif

            <a href="{{ route('projects.show', $project) }}"
               class="mt-7 inline-flex items-center gap-2 text-[#1a3c2a] font-semibold hover:text-[#f5a623] transition-colors w-fit">
                Read the case study
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        {{-- Visual. App screenshots are tall, so they sit contained on the brand
             gradient like a device shot rather than being cropped to fill. --}}
        <a href="{{ route('projects.show', $project) }}"
           class="bg-gradient-to-br {{ $project->color }} min-h-[13rem] flex items-center justify-center p-6 md:p-8 order-first md:order-last overflow-hidden">
            @if ($project->image)
                <img src="{{ asset($project->image) }}" alt="Screenshot of {{ $project->title }}"
                     class="max-h-64 md:max-h-80 w-auto rounded-xl shadow-2xl ring-1 ring-black/10" loading="lazy">
            @else
                <x-icon :name="$project->icon" class="w-16 h-16 text-white/90" />
            @endif
        </a>
    </div>
</article>
