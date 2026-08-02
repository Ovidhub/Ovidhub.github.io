<section id="projects" class="py-20 px-4 bg-gray-50">
    <div class="max-w-6xl mx-auto">
        <div class="flex flex-col md:flex-row md:items-end md:justify-between mb-12">
            <div class="max-w-2xl">
                <span class="text-[#f5a623] font-semibold text-sm uppercase tracking-wider">&mdash; Also Built</span>
                <h2 class="text-3xl md:text-4xl font-bold text-[#1a3c2a] mt-2">Other work</h2>
                <p class="text-gray-600 mt-3">Client sites, stores and smaller products shipped along the way.</p>
            </div>
            <a href="{{ route('projects.index') }}" class="mt-6 md:mt-0 shrink-0 border-2 border-[#1a3c2a] text-[#1a3c2a] px-6 py-3 rounded-full font-semibold flex items-center gap-2 hover:bg-[#1a3c2a] hover:text-white transition-colors w-fit">
                View all
                <x-icon name="arrow-right" class="w-4 h-4" />
            </a>
        </div>

        @if ($projects->isEmpty())
            <p class="text-gray-500">Projects coming soon.</p>
        @else
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($projects as $project)
                    <x-project-card :project="$project" />
                @endforeach
            </div>
        @endif
    </div>
</section>
