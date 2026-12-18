@extends('layouts.app')

@section('title', $project['title'])

@section('meta_description', $project['summary'])

@section('content')
    @php
        $media = config('propshouse.media');
        $heroMedia = $media[$project['media']];
    @endphp

    {{-- PROJECT HERO --}}
    <section class="border-b border-line bg-chalk" aria-labelledby="project-heading">
        <div class="site-container pb-12 pt-7 sm:pb-16 sm:pt-9 lg:pb-20 lg:pt-10">
            <nav aria-label="Breadcrumb" class="text-[13px] leading-snug text-ash">
                <ol class="flex flex-wrap items-center gap-x-2 gap-y-1">
                    <li><a href="{{ route('home') }}" class="rounded-[2px] underline-offset-4 hover:text-ink hover:underline">Home</a></li>
                    <li aria-hidden="true" class="text-ash/60">/</li>
                    <li><a href="{{ route('projects.index') }}" class="rounded-[2px] underline-offset-4 hover:text-ink hover:underline">Projects</a></li>
                    <li aria-hidden="true" class="text-ash/60">/</li>
                    <li aria-current="page" class="font-medium text-ink">{{ $project['title'] }}</li>
                </ol>
            </nav>

            <div class="mt-8 grid grid-cols-12 items-end gap-x-6 gap-y-6 sm:mt-10">
                <div class="col-span-12 lg:col-span-8">
                    <p class="archive-meta text-ash">Project archive / {{ $project['index'] }}</p>
                    <h1 id="project-heading" class="type-display mt-4">
                        {{ $project['title'] }}
                    </h1>
                </div>

                <div class="col-span-12 sm:col-span-8 lg:col-span-4 lg:pb-1.5">
                    <p class="type-lead">{{ $project['summary'] }}</p>
                </div>
            </div>

            <div class="mt-9 sm:mt-12">
                <x-media-image
                    :media="$heroMedia"
                    ratio-class="aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/9]"
                    variant="project"
                    :index="$project['index'] ?? null"
                    loading="eager"
                />
            </div>
        </div>
    </section>

    {{-- PROJECT DETAIL --}}
    <section class="border-b border-line bg-white" aria-labelledby="project-detail-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                <div class="col-span-12 lg:col-span-5">
                    <x-section-label text="Project overview" />
                    <h2 id="project-detail-heading" class="type-h2 mt-4 max-w-md">
                        The brief and <em class="italic">the contribution.</em>
                    </h2>
                    <p class="type-body mt-6">{{ $project['overview'] }}</p>
                </div>

                <div class="col-span-12 sm:col-span-9 lg:col-span-6 lg:col-start-7">
                    <x-media-image :media="$media['detail_a']" />
                </div>

                <div class="col-span-12 sm:col-span-7 lg:col-span-5">
                    <x-media-image :media="$media['detail_b']" />
                </div>

                <div class="col-span-12 sm:col-span-8 lg:col-span-6 lg:col-start-7 lg:pt-4">
                    <div class="border-t border-ink/25 pt-5">
                        <x-section-label text="Props & spaces" />
                        <h3 class="type-h3 mt-3">Spaces and set pieces.</h3>
                        <p class="type-body mt-4">{{ $project['props'] }}</p>
                    </div>

                    <div class="mt-10 border-t border-ink/20 pt-5">
                        <x-section-label text="Production notes" />
                        <h3 class="type-h3 mt-3">Credits and notes.</h3>
                        <p class="type-body mt-4">{{ $project['notes'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- PROJECT NAVIGATION --}}
    <section class="bg-paper" aria-label="Project navigation">
        <div class="site-container py-12 lg:py-16">
            <div class="grid grid-cols-12 gap-x-6 gap-y-10 border-t border-ink/20 pt-8">
                <div class="col-span-12 sm:col-span-5">
                    <p class="type-kicker">Project archive</p>
                    <a href="{{ route('projects.index') }}" class="group mt-3 inline-flex items-center gap-3 rounded-[2px]">
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="size-4 shrink-0 text-ash transition-transform duration-200 group-hover:-translate-x-0.5 group-hover:text-ink" aria-hidden="true">
                            <path d="M13.5 8h-11M6.5 4l-4 4 4 4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        <span class="font-display text-[1.9rem] font-bold leading-none tracking-[-0.03em] underline-offset-4 group-hover:underline sm:text-[2.2rem]">All projects</span>
                    </a>
                </div>

                <div class="col-span-12 sm:col-span-6 sm:col-start-7 sm:text-right">
                    <p class="type-kicker">Next project</p>
                    <a href="{{ route('projects.show', $nextProject['slug']) }}" class="group mt-3 inline-flex flex-wrap items-center gap-3 rounded-[2px] sm:justify-end">
                        <span class="font-display text-[1.9rem] font-bold leading-none tracking-[-0.03em] underline-offset-4 group-hover:underline sm:text-[2.2rem]">{{ $nextProject['title'] }}</span>
                        <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="size-4 shrink-0 text-ash transition-transform duration-200 group-hover:translate-x-0.5 group-hover:text-ink" aria-hidden="true">
                            <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
