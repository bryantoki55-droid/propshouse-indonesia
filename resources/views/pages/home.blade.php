@extends('layouts.app')

@section('title', 'Company Profile')

@section('meta_description', 'Propshouse Indonesia provides vintage-themed film production properties and studio spaces for film and photography productions.')

@section('content')
    @php
        $media = config('propshouse.media');
        $company = config('propshouse.company');
        $about = config('propshouse.about');
        $capabilities = config('propshouse.capabilities');
        $businessAreas = config('propshouse.business_areas');
        $highlights = config('propshouse.highlights');
    @endphp

    {{-- HERO --}}
    <section class="border-b border-line bg-chalk" aria-labelledby="hero-heading">
        <div class="site-container pb-14 pt-10 sm:pb-16 sm:pt-14 lg:pb-20 lg:pt-16">
            <div class="grid grid-cols-12 items-center gap-x-6 gap-y-10">
                <div class="col-span-12 lg:col-span-7">
                    <p class="type-kicker">Propshouse Indonesia</p>
                    <h1 id="hero-heading" class="type-display mt-5">
                        <span class="block">Vintage spaces</span>
                        <span class="block">for film and</span>
                        <em class="block italic">photography.</em>
                    </h1>
                    <p class="type-lead mt-6 max-w-xl">
                        {{ $company['description'] }}
                    </p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-button :href="route('about')" variant="primary" arrow>Explore the company</x-button>
                        <x-button :href="route('projects.index')" variant="outline">View projects</x-button>
                    </div>
                </div>

                <div class="col-span-12 sm:col-span-8 sm:col-start-5 lg:col-span-5 lg:col-start-8">
                    <x-media-image :media="$media['hero']" loading="eager" />
                </div>
            </div>

            <div class="mt-12 border-t border-line pt-6 sm:mt-14">
                <div class="grid gap-6 sm:grid-cols-3 sm:gap-8">
                    @foreach ($businessAreas as $area)
                        @php
                            $areaHref = route($area['route']).($area['fragment'] ? '#'.$area['fragment'] : '');
                        @endphp
                        <a href="{{ $areaHref }}" class="group block rounded-[2px]">
                            <span class="flex items-center justify-between gap-3 text-[15px] font-semibold text-ink">
                                <span class="underline-offset-4 group-hover:underline">{{ $area['label'] }}</span>
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="size-3.5 shrink-0 text-ash transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-ink" aria-hidden="true">
                                    <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </span>
                            <span class="mt-1.5 block text-sm leading-relaxed text-ash">{{ $area['description'] }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- COMPANY INTRODUCTION --}}
    <section class="border-b border-line bg-white" aria-labelledby="intro-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 items-start gap-x-6 gap-y-10">
                <div class="col-span-12 sm:col-span-6 lg:col-span-4">
                    <x-media-image :media="$media['intro']" />
                </div>

                <div class="col-span-12 lg:col-span-6 lg:col-start-7 lg:pt-3">
                    <x-section-label text="The company" />
                    <h2 id="intro-heading" class="type-h2 mt-4 max-w-xl">
                        Period character, <em class="italic">ready for production.</em>
                    </h2>
                    <div class="mt-6 max-w-xl space-y-5 type-body">
                        <p>{{ $about['overview'] }}</p>
                        <p>{{ $about['focus_statement'] }}</p>
                    </div>
                    <div class="mt-8">
                        <a href="{{ route('about') }}" class="link-arrow group">
                            More about the company
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- BUSINESS CAPABILITIES --}}
    <section class="border-b border-line bg-paper" aria-labelledby="capabilities-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-5">
                <div class="col-span-12 lg:col-span-7">
                    <x-section-label text="Capabilities" />
                    <h2 id="capabilities-heading" class="type-h2 mt-4 max-w-xl">
                        Two rental capabilities, one company.
                    </h2>
                </div>
                <p class="col-span-12 type-body lg:col-span-4 lg:col-start-9">
                    Studio Rental and Property Rental sit at the centre of what Propshouse Indonesia offers, each suited to a different production need.
                </p>
            </div>

            <div class="mt-12 space-y-16 lg:mt-16 lg:space-y-24">
                @foreach ($capabilities as $capability)
                    @php $reversed = $loop->even; @endphp

                    <article class="grid grid-cols-12 items-center gap-x-6 gap-y-8">
                        <div class="col-span-12 lg:col-span-7 {{ $reversed ? 'lg:col-start-6 lg:row-start-1' : 'lg:col-start-1' }}">
                            <x-media-image :media="$media[$capability['media']]" ratio-class="aspect-[4/3] lg:aspect-[16/10]" />
                        </div>

                        <div class="col-span-12 lg:col-span-4 {{ $reversed ? 'lg:col-start-1 lg:row-start-1' : 'lg:col-start-9' }}">
                            <h3 class="type-h3 text-[2rem] sm:text-[2.35rem]">
                                {{ $capability['title'] }}
                            </h3>
                            <p class="type-body mt-4">{{ $capability['summary'] }}</p>
                            <div class="mt-6">
                                <a href="{{ route($capability['route']).'#'.$capability['fragment'] }}" class="link-arrow group">
                                    Explore {{ $capability['title'] }}
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                        <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SELECTED PROJECTS --}}
    <section class="border-b border-line bg-chalk" aria-labelledby="projects-heading">
        <div class="site-container section-pad">
            <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between">
                <div class="max-w-2xl">
                    <x-section-label text="Project archive" />
                    <h2 id="projects-heading" class="type-h2 mt-4">
                        Selected projects.
                    </h2>
                    <p class="type-body mt-4 max-w-xl">
                        A record of productions and the vintage properties and studio spaces behind them.
                    </p>
                </div>
                <a href="{{ route('projects.index') }}" class="link-arrow group shrink-0 sm:pb-1.5">
                    View all projects
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>

            <div class="mt-10 grid grid-cols-12 gap-x-6 gap-y-12 lg:mt-14 lg:gap-y-20">
                @foreach ($projects as $project)
                    @switch($loop->index)
                        @case(0)
                            <x-project-card
                                :project="$project"
                                :media="$media[$project['media']]"
                                frame-class="md:col-span-7"
                                ratio-class="aspect-[4/3]"
                                eager
                            />
                            @break

                        @case(1)
                            <x-project-card
                                :project="$project"
                                :media="$media[$project['media']]"
                                frame-class="md:col-span-4 md:col-start-9 md:mt-24"
                                ratio-class="aspect-[3/4]"
                            />
                            @break

                        @case(2)
                            <x-project-card
                                :project="$project"
                                :media="$media[$project['media']]"
                                frame-class="md:col-span-5"
                                ratio-class="aspect-[4/5]"
                            />
                            @break

                        @case(3)
                            <x-project-card
                                :project="$project"
                                :media="$media[$project['media']]"
                                frame-class="md:col-span-6 md:col-start-7 md:mt-12 lg:mt-20"
                                ratio-class="aspect-[16/10]"
                            />
                            @break
                    @endswitch
                @endforeach
            </div>
        </div>
    </section>

    {{-- COMPANY HIGHLIGHTS — VERIFIED FACTS ONLY --}}
    <section class="border-b border-line bg-paper" aria-labelledby="highlights-heading">
        <div class="site-container py-16 sm:py-20 lg:py-24">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-5">
                <div class="col-span-12 lg:col-span-7">
                    <x-section-label text="At a glance" />
                    <h2 id="highlights-heading" class="type-h2 mt-4">
                        Company highlights.
                    </h2>
                </div>
                <p class="col-span-12 type-body lg:col-span-4 lg:col-start-9">
                    What Propshouse Indonesia does, in plain terms.
                </p>
            </div>

            <dl class="mt-10 grid gap-x-8 gap-y-8 sm:grid-cols-2 lg:mt-12 lg:grid-cols-4">
                @foreach ($highlights as $highlight)
                    <div class="border-t border-ink/25 pt-5">
                        <dt class="type-h3 text-[1.65rem]">
                            {{ $highlight['title'] }}
                        </dt>
                        <dd class="mt-3 text-sm leading-relaxed text-ash">
                            {{ $highlight['detail'] }}
                        </dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </section>

    {{-- CONTACT CTA --}}
    <x-contact-cta
        label="Start a conversation"
        title="Let’s find the right space for your next production."
        description="Tell us whether you need a studio space or a vintage property, and we’ll direct your inquiry to the right area."
        button-label="Start an inquiry"
    />
@endsection
