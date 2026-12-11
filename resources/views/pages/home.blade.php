@extends('layouts.site')

@section('content')
    {{-- Reel hero: brand + Watch Reel — portfolio-first, BASIC-style --}}
    <section class="relative min-h-[100svh] overflow-hidden bg-ink text-paper" data-reel-hero>
        <div class="absolute inset-0">
            <video
                class="hero-video"
                autoplay
                muted
                loop
                playsinline
                preload="metadata"
                poster="{{ asset('videos/hero-poster.jpg') }}"
            >
                <source src="{{ asset('videos/hero-loop.mp4') }}" type="video/mp4">
            </video>
            <div class="absolute inset-0 bg-ink/25"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-ink/70 via-transparent to-ink/20"></div>
            <div class="grain absolute inset-0"></div>
        </div>

        <div class="site-container relative flex min-h-[100svh] flex-col justify-between pb-10 pt-28 lg:pb-14 lg:pt-32">
            <div>
                <p class="wow eyebrow text-paper/60" data-wow-animation="fadeInDown">
                    {{ $site['site_name'] ?? 'Neotelabs' }}
                    <span class="text-paper/35"> · Digital Agency</span>
                </p>
            </div>

            <div class="flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
                <h1 class="wow max-w-4xl display-xl text-paper" data-wow-animation="fadeInUp" data-wow-delay="0.08s" style="line-height: 1.02;">
                    We bridge
                    <span class="hero-word hero-word--a">Products</span>
                    &amp;
                    <span class="hero-word hero-word--b">Customers</span>
                </h1>

                <button
                    type="button"
                    data-watch-reel
                    class="wow self-start text-left text-sm font-medium uppercase tracking-[0.2em] text-paper underline underline-offset-8 transition hover:text-paper/70 lg:self-end"
                    data-wow-animation="fadeInUp"
                    data-wow-delay="0.2s"
                >
                    Watch Reel
                </button>
            </div>
        </div>
    </section>

    {{-- Mission — one short block --}}
    <section class="site-container py-24 lg:py-32">
        <div class="wow max-w-4xl" data-wow-animation="fadeInUp">
            <h2 class="display-lg text-balance" style="font-size: clamp(1.85rem, 3.5vw, 3.25rem); line-height: 1.2;">
                {{ $site['hero_subheadline'] ?? 'A digital branding and product studio building experiences that turn ambition into company value.' }}
            </h2>
        </div>
    </section>

    {{-- Featured engagements — giant case tiles --}}
    <section class="site-container pb-8 lg:pb-12">
        <div class="wow flex items-end justify-between gap-6" data-wow-animation="fadeInUp">
            <div>
                <p class="eyebrow">Featured engagements</p>
                <h2 class="mt-4 display-md">Selected work</h2>
            </div>
            <a href="{{ route('projects.index') }}" class="text-sm font-medium uppercase tracking-[0.16em] text-ink underline underline-offset-8">All work</a>
        </div>
    </section>

    <section class="pb-24 lg:pb-32">
        <div class="space-y-0">
            @foreach ($projects->take(4) as $index => $project)
                @php
                    $line = $project->headline ?: $project->excerpt;
                @endphp
                <a
                    href="{{ route('projects.show', $project) }}"
                    class="wow group relative block overflow-hidden bg-ink text-paper"
                    data-wow-animation="fadeInUp"
                    data-wow-delay="{{ number_format(0.05 * min($index, 3), 2) }}s"
                >
                    <div class="relative min-h-[70vh] lg:min-h-[85vh]">
                        <img
                            src="{{ $project->coverUrl() }}"
                            alt="{{ $project->title }}"
                            class="absolute inset-0 h-full w-full object-cover transition duration-[1.2s] ease-agency group-hover:scale-[1.03]"
                            loading="{{ $index === 0 ? 'eager' : 'lazy' }}"
                        >
                        <div class="absolute inset-0 bg-ink/35 transition group-hover:bg-ink/45"></div>
                        <div class="absolute inset-0 bg-gradient-to-t from-ink via-ink/20 to-transparent"></div>

                        <div class="site-container relative flex min-h-[70vh] flex-col justify-end pb-12 pt-24 lg:min-h-[85vh] lg:pb-16">
                            <p class="text-sm uppercase tracking-[0.2em] text-paper/65">
                                {{ $project->client ?: ($project->categories->pluck('name')->first() ?: 'Project') }}
                            </p>
                            <h3 class="mt-4 max-w-4xl font-display text-4xl font-bold tracking-tight sm:text-5xl lg:text-6xl" style="line-height: 1.08;">
                                {{ $project->title }}
                            </h3>
                            @if ($line)
                                <p class="mt-5 max-w-2xl text-base font-light leading-relaxed text-paper/75 sm:text-lg">
                                    {{ \Illuminate\Support\Str::limit($line, 140) }}
                                </p>
                            @endif
                            <span class="mt-8 inline-block text-sm uppercase tracking-[0.18em] text-paper/55 underline underline-offset-8 transition group-hover:text-paper">
                                View case
                            </span>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endsection
