@extends('layouts.site')

@section('title', $project->title.' — '.($site['site_name'] ?? 'Neotelabs'))
@section('meta_description', $project->headline ?? $project->excerpt ?? $project->title)

@section('content')
    @php
        $metrics = $project->resultMetrics();
        $headline = $project->headline ?: $project->excerpt;
        $year = optional($project->published_at)->format('Y');
    @endphp

    <article class="case-study">
        {{-- Hero: title + long narrative headline --}}
        <section class="relative overflow-hidden bg-ink text-paper">
            <div class="absolute inset-0">
                <img src="{{ $project->coverUrl() }}" alt="" class="h-full w-full object-cover opacity-40">
                <div class="absolute inset-0 bg-ink/55"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/55 to-ink/25"></div>
                <div class="grain absolute inset-0"></div>
            </div>

            <div class="site-container relative flex min-h-[88svh] flex-col justify-end pb-14 pt-32 lg:pb-20 lg:pt-40">
                <p class="wow eyebrow text-paper/65" data-wow-animation="fadeInDown">
                    {{ $project->categories->pluck('name')->join(' · ') ?: 'Case study' }}
                    @if ($project->client)
                        · {{ $project->client }}
                    @endif
                </p>

                <h1 class="wow mt-6 max-w-5xl display-xl text-paper" data-wow-animation="fadeInUp" data-wow-delay="0.08s" style="line-height: 1.05;">
                    {{ $project->title }}
                </h1>

                @if ($headline)
                    <p class="wow mt-8 max-w-3xl font-light text-paper/80" data-wow-animation="fadeInUp" data-wow-delay="0.18s" style="font-size: clamp(1.25rem, 2.4vw, 1.85rem); line-height: 1.35;">
                        {{ $headline }}
                    </p>
                @endif

                <div class="wow mt-12 flex flex-wrap gap-x-10 gap-y-3 text-sm uppercase tracking-[0.16em] text-paper/55" data-wow-animation="fadeInUp" data-wow-delay="0.28s">
                    @if ($project->client)<span>Client · {{ $project->client }}</span>@endif
                    @if ($project->skills)<span>Services · {{ $project->skills }}</span>@endif
                    @if ($year)<span>Year · {{ $year }}</span>@endif
                </div>
            </div>
        </section>

        {{-- Challenge / Approach --}}
        @if ($project->challenge || $project->approach)
            <section class="site-container py-20 lg:py-28">
                <div class="grid gap-16 lg:grid-cols-2 lg:gap-20">
                    @if ($project->challenge)
                        <div class="wow" data-wow-animation="fadeInUp">
                            <p class="eyebrow">Challenge</p>
                            <p class="mt-6 body-lg text-ink" style="font-size: clamp(1.15rem, 1.8vw, 1.4rem);">
                                {{ $project->challenge }}
                            </p>
                        </div>
                    @endif
                    @if ($project->approach)
                        <div class="wow" data-wow-animation="fadeInUp" data-wow-delay="0.1s">
                            <p class="eyebrow">Approach</p>
                            <p class="mt-6 body-lg text-ink" style="font-size: clamp(1.15rem, 1.8vw, 1.4rem);">
                                {{ $project->approach }}
                            </p>
                        </div>
                    @endif
                </div>
            </section>
        @endif

        {{-- Pull quote --}}
        @if ($project->quote)
            <section class="border-y border-ink/10 bg-white">
                <div class="site-container py-20 lg:py-28">
                    <blockquote class="wow max-w-4xl" data-wow-animation="fadeInUp">
                        <p class="font-display font-bold tracking-tight text-ink" style="font-size: clamp(1.75rem, 4vw, 3.25rem); line-height: 1.15;">
                            “{{ $project->quote }}”
                        </p>
                        @if ($project->quote_author)
                            <footer class="mt-8 text-sm uppercase tracking-[0.18em] text-mist">
                                {{ $project->quote_author }}
                            </footer>
                        @endif
                    </blockquote>
                </div>
            </section>
        @endif

        {{-- Full-bleed image break --}}
        <section class="relative overflow-hidden bg-ink">
            <div class="parallax-frame min-h-[55vh] lg:min-h-[70vh]">
                <div class="parallax-layer" data-parallax="0.18">
                    <img src="{{ $project->coverUrl() }}" alt="{{ $project->title }}">
                </div>
            </div>
        </section>

        {{-- Results --}}
        @if (count($metrics))
            <section class="site-container py-20 lg:py-28">
                <p class="wow eyebrow" data-wow-animation="fadeInDown">Results</p>
                <h2 class="wow mt-5 display-lg max-w-3xl" data-wow-animation="fadeInUp">Outcomes that moved the needle</h2>
                <div class="wow project-results mt-14" data-wow-animation="fadeInUp" data-wow-delay="0.1s">
                    @foreach ($metrics as $metric)
                        <div>
                            <p class="project-result__value text-ink">{{ $metric['value'] }}</p>
                            <p class="project-result__label">{{ $metric['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Long-form story --}}
        @if ($project->content)
            <section class="border-t border-ink/10 bg-white">
                <div class="site-container py-20 lg:py-28">
                    <div class="wow mx-auto max-w-3xl case-study-prose" data-wow-animation="fadeInUp">
                        {!! $project->content !!}
                    </div>
                </div>
            </section>
        @endif

        {{-- CTA --}}
        <section class="bg-ink text-paper">
            <div class="site-container py-20 lg:py-28">
                <div class="wow max-w-4xl" data-wow-animation="fadeInUp">
                    <p class="eyebrow text-paper/45">Next</p>
                    <h2 class="mt-6 display-lg">
                        We collaborate with ambitious brands and people.
                    </h2>
                    <p class="mt-6 max-w-xl body-lg text-paper/65">
                        Let’s build something that earns attention — and results.
                    </p>
                    <div class="mt-10 flex flex-wrap gap-4">
                        <a href="{{ route('contact') }}" class="btn-primary bg-paper text-ink hover:bg-accent hover:text-paper">Start a project</a>
                        <a href="{{ route('projects.index') }}" class="btn-ghost-light">More work</a>
                    </div>
                </div>
            </div>
        </section>

        {{-- Related --}}
        @if ($related->isNotEmpty())
            <section class="site-container py-20 lg:py-28">
                <p class="eyebrow">Selected work</p>
                <h2 class="mt-5 display-md">More case studies</h2>
                <div class="mt-12 grid gap-12 md:grid-cols-3">
                    @foreach ($related as $item)
                        @php $relatedMetrics = $item->resultMetrics(); @endphp
                        <a href="{{ route('projects.show', $item) }}" class="group block">
                            <div class="overflow-hidden bg-ink">
                                <img src="{{ $item->coverUrl() }}" alt="" class="aspect-[4/3] w-full object-cover transition duration-700 group-hover:scale-[1.03]" loading="lazy">
                            </div>
                            <p class="mt-5 text-sm uppercase tracking-[0.16em] text-mist">{{ $item->client ?: 'Project' }}</p>
                            <h3 class="mt-2 font-display text-2xl font-bold tracking-tight transition group-hover:text-accent" style="line-height: 1.15;">
                                {{ $item->title }}
                            </h3>
                            @if (isset($relatedMetrics[0]))
                                <p class="mt-3 text-sm text-mist">
                                    <span class="font-medium text-ink">{{ $relatedMetrics[0]['value'] }}</span>
                                    {{ $relatedMetrics[0]['label'] }}
                                </p>
                            @endif
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
