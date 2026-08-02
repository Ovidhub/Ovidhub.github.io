@if ($caseStudies->isNotEmpty())
    <section id="case-studies" class="py-20 px-4 bg-gray-50">
        <div class="max-w-5xl mx-auto">
            <div class="max-w-2xl">
                <span class="text-[#f5a623] font-semibold text-sm uppercase tracking-wider">&mdash; Selected Work</span>
                <h2 class="text-3xl md:text-4xl font-bold text-[#1a3c2a] mt-2">Case studies</h2>
                <p class="text-gray-600 mt-4 text-lg">
                    Platforms I've architected and built end to end. Some are live, some are in
                    active development &mdash; each one says which.
                </p>
            </div>

            <div class="mt-12 space-y-8">
                @foreach ($caseStudies as $i => $caseStudy)
                    <x-case-study-card :project="$caseStudy" :index="$i" />
                @endforeach
            </div>
        </div>
    </section>
@endif
