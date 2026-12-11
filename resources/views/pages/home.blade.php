@extends('layouts.site')

@section('content')
    {{-- Brand-led hero with autoplaying showreel (muted by default) --}}
    <section class="relative min-h-[100svh] overflow-hidden bg-ink text-paper" data-reel-hero>
        <div class="absolute inset-0">
            <video
                class="hero-video"
                autoplay
                muted
                loop
                playsinline
                preload="auto"
                poster="{{ asset('videos/hero-poster.jpg') }}"
            >
                <source src="{{ asset('videos/hero-loop.mp4') }}" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-ink/20"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-ink/75 via-ink/15 to-ink/30"></div>
            <div class="grain absolute inset-0"></div>
        </div>

        <div class="site-container relative flex min-h-[100svh] flex-col justify-end pb-12 pt-28 lg:pb-16 lg:pt-32">
            <p class="wow font-display text-[clamp(3.5rem,12vw,9.5rem)] font-bold tracking-tight text-paper" data-wow-animation="fadeInUp" style="line-height: 0.9;">
                {{ $site['site_name'] ?? 'Neotelabs' }}
            </p>

            <div class="mt-8 flex flex-col gap-8 lg:mt-10 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-xl">
                    <h1 class="wow text-xl font-light leading-snug text-paper/85 sm:text-2xl lg:text-[1.65rem]" data-wow-animation="fadeInUp" data-wow-delay="0.08s">
                        We bridge
                        <span class="hero-word hero-word--a font-medium">Products</span>
                        &amp;
                        <span class="hero-word hero-word--b font-medium">Customers</span>
                        — from Dar es Salaam to the brands that need to grow.
                    </h1>
                </div>

                <div class="wow flex flex-wrap items-center gap-x-8 gap-y-4" data-wow-animation="fadeInUp" data-wow-delay="0.16s">
                    <a href="{{ route('projects.index') }}" class="text-sm font-medium uppercase tracking-[0.18em] text-paper underline underline-offset-8 transition hover:text-paper/70">
                        Explore work
                    </a>
                    <button
                        type="button"
                        data-watch-reel
                        class="text-sm font-medium uppercase tracking-[0.18em] text-paper/55 transition hover:text-paper"
                    >
                        Sound on
                    </button>
                </div>
            </div>
        </div>
    </section>

    {{-- One purpose: studio stance --}}
    <section class="site-container py-24 lg:py-32">
        <div class="wow grid gap-10 lg:grid-cols-12 lg:gap-16" data-wow-animation="fadeInUp">
            <p class="eyebrow lg:col-span-3">Studio</p>
            <p class="max-w-3xl text-balance font-display text-[clamp(1.65rem,3vw,2.75rem)] font-bold tracking-tight text-ink lg:col-span-9" style="line-height: 1.2;">
                {{ $site['hero_subheadline'] ?? 'A digital growth partner turning brand ambition into experiences that convert.' }}
            </p>
        </div>
    </section>

    {{-- Work: numbered, alternating rhythm — not stacked BASIC clones --}}
    <section class="pb-8 lg:pb-10">
        <div class="site-container wow flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between" data-wow-animation="fadeInUp">
            <div>
                <p class="eyebrow">Work</p>
                <h2 class="mt-3 display-md">Projects that moved the needle</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="text-sm font-medium uppercase tracking-[0.16em] text-ink/55 transition hover:text-ink">
                Full archive →
            </a>
        </div>
    </section>

    <section class="pb-28 lg:pb-36">
        <div class="flex flex-col gap-10 lg:gap-14">
            @foreach ($projects->take(4) as $index => $project)
                @php
                    $line = $project->headline ?: $project->excerpt;
                    $flip = $index % 2 === 1;
                @endphp
                <a
                    href="{{ route('projects.show', $project) }}"
                    class="wow group block"
                    data-wow-animation="fadeInUp"
                    data-wow-delay="{{ number_format(0.04 * min($index, 3), 2) }}s"
                >
                    @php
                        $tileH = $index === 0 ? 'min-h-[72vh] lg:min-h-[88vh]' : 'min-h-[56vh] lg:min-h-[68vh]';
                    @endphp
                    <div class="relative overflow-hidden bg-ink text-paper {{ $tileH }}">
                        <img
                            src="{{ $project->coverUrl() }}"
                            alt="{{ $project->title }}"
                            class="absolute inset-0 h-full w-full object-cover transition duration-[1.15s] ease-agency group-hover:scale-[1.035]"
                            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                        >
                        <div class="absolute inset-0 bg-ink/30 transition group-hover:bg-ink/40"></div>
                        <div class="absolute inset-0 {{ $flip ? 'bg-gradient-to-l' : 'bg-gradient-to-r' }} from-ink/80 via-ink/25 to-transparent"></div>

                        <div class="site-container relative flex {{ $tileH }} flex-col justify-between py-10 lg:py-14 {{ $flip ? 'items-end text-right' : '' }}">
                            <p class="font-display text-5xl font-bold tabular-nums text-paper/25 sm:text-6xl lg:text-7xl">
                                {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}
                            </p>

                            <div class="max-w-2xl {{ $flip ? 'ml-auto' : '' }}">
                                <p class="text-xs uppercase tracking-[0.22em] text-paper/60">
                                    {{ $project->client ?: ($project->categories->pluck('name')->first() ?: 'Project') }}
                                </p>
                                <h3 class="mt-3 font-display text-3xl font-bold tracking-tight sm:text-4xl lg:text-5xl" style="line-height: 1.08;">
                                    {{ $project->title }}
                                </h3>
                                @if ($line)
                                    <p class="mt-4 text-base font-light leading-relaxed text-paper/70 sm:text-lg">
                                        {{ \Illuminate\Support\Str::limit($line, 120) }}
                                    </p>
                                @endif
                                <span class="mt-7 inline-block text-sm uppercase tracking-[0.16em] text-accent transition group-hover:text-paper">
                                    Open project
                                </span>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection
