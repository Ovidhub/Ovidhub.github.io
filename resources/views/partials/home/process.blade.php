@php
    $steps = [
        [
            'title' => 'Scoping call',
            'meta' => '30 min, free',
            'body' => 'Goals, constraints, budget. You leave with a written scope whether we work together or not.',
        ],
        [
            'title' => 'Technical proposal',
            'meta' => '2–3 days',
            'body' => 'Architecture, stack, milestones and a fixed price. No surprises later.',
        ],
        [
            'title' => 'Build in milestones',
            'meta' => '2–8 weeks typical',
            'body' => 'Weekly demo links. You see working software every week, not status reports.',
        ],
        [
            'title' => 'Handover + support',
            'meta' => '30 days included',
            'body' => 'Deployment, documentation and a walkthrough. 30 days of bug fixes at no charge.',
        ],
    ];

    $timelines = [
        ['label' => 'MVP / single platform', 'value' => '4–6 weeks'],
        ['label' => 'Multi-surface (web + mobile)', 'value' => '8–12 weeks'],
        ['label' => 'Scoped feature or rescue', 'value' => '1–3 weeks'],
    ];
@endphp

<section id="process" class="py-20 px-4 bg-white">
    <div class="max-w-5xl mx-auto">
        <div class="max-w-2xl">
            <span class="text-[#f5a623] font-semibold text-sm uppercase tracking-wider">&mdash; Process</span>
            <h2 class="text-3xl md:text-4xl font-bold text-[#1a3c2a] mt-2">How I work</h2>
        </div>

        <ol class="mt-12 grid sm:grid-cols-2 gap-x-10 gap-y-8">
            @foreach ($steps as $i => $step)
                <li data-reveal class="flex gap-4">
                    <span class="shrink-0 w-9 h-9 rounded-full bg-[#1a3c2a] text-[#f5a623] font-bold flex items-center justify-center text-sm">
                        {{ $i + 1 }}
                    </span>
                    <div>
                        <div class="flex flex-wrap items-baseline gap-x-3">
                            <h3 class="font-bold text-lg text-[#1a3c2a]">{{ $step['title'] }}</h3>
                            <span class="text-sm font-medium text-[#f5a623]">{{ $step['meta'] }}</span>
                        </div>
                        <p class="text-gray-600 mt-1.5 leading-relaxed">{{ $step['body'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>

        <div data-reveal class="mt-14 border border-gray-200 rounded-2xl p-7 md:p-8 bg-gray-50">
            <h3 class="font-bold text-[#1a3c2a] text-lg">Typical timelines</h3>
            <dl class="mt-5 grid sm:grid-cols-3 gap-6">
                @foreach ($timelines as $timeline)
                    <div>
                        <dd class="text-2xl font-bold text-[#1a3c2a]">{{ $timeline['value'] }}</dd>
                        <dt class="text-sm text-gray-500 mt-1">{{ $timeline['label'] }}</dt>
                    </div>
                @endforeach
            </dl>
            <p class="text-sm text-gray-500 mt-6">
                Estimates, not promises &mdash; the proposal in step 2 carries the real dates.
            </p>
        </div>
    </div>
</section>
