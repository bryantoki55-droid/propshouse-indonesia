@extends('layouts.app')

@section('title', 'Our Projects')

@section('meta_description', 'Projects — a visual record of Propshouse Indonesia productions and the vintage film properties and studio spaces behind them.')

@section('content')
    @php
        $media = config('propshouse.media');

        $frames = [
            ['frame' => 'md:col-span-7 md:col-start-1', 'ratio' => 'aspect-[4/3]'],
            ['frame' => 'md:col-span-4 md:col-start-9 md:mt-20', 'ratio' => 'aspect-[3/4]'],
            ['frame' => 'md:col-span-4 md:col-start-2 md:mt-8', 'ratio' => 'aspect-[4/5]'],
            ['frame' => 'md:col-span-6 md:col-start-7 md:mt-20', 'ratio' => 'aspect-[16/10]'],
            ['frame' => 'md:col-span-5 md:col-start-1 md:mt-4', 'ratio' => 'aspect-[4/5]'],
            ['frame' => 'md:col-span-5 md:col-start-8 md:mt-24', 'ratio' => 'aspect-[4/3]'],
        ];
    @endphp

    {{-- PROJECTS HERO --}}
    <section class="border-b border-line bg-paper" aria-labelledby="projects-hero-heading">
        <div class="site-container pb-12 pt-12 sm:pb-14 sm:pt-16 lg:pb-16 lg:pt-20">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-8">
                <div class="col-span-12 lg:col-span-8">
                    <p class="type-kicker">Project archive</p>
                    <h1 id="projects-hero-heading" class="type-display mt-5">
                        Selected work,
                        <em class="block italic">on screen.</em>
                    </h1>
                </div>

                <div class="col-span-12 sm:col-span-8 lg:col-span-4 lg:pb-1">
                    <p class="type-lead">
                        A record of Propshouse Indonesia productions and the vintage properties and studio spaces behind them.
                    </p>
                    <p class="mt-3 text-sm leading-relaxed text-ash">
                        Stills, credits, and production notes are being prepared for publication.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- PROJECT GALLERY --}}
    <section class="bg-white" aria-labelledby="project-gallery-heading">
        <div class="site-container py-14 sm:py-20 lg:py-24">
            <h2 id="project-gallery-heading" class="sr-only">Project gallery</h2>

            <div class="grid grid-cols-12 gap-x-6 gap-y-12 lg:gap-y-16">
                @foreach ($projects as $project)
                    @php $frame = $frames[$loop->index] ?? ['frame' => 'md:col-span-6', 'ratio' => 'aspect-[4/3]']; @endphp

                    <x-project-card
                        :project="$project"
                        :media="$media[$project['media']]"
                        :frame-class="$frame['frame']"
                        :ratio-class="$frame['ratio']"
                        :eager="$loop->first"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- CONTACT CTA --}}
    <x-contact-cta
        label="Your production"
        title="Looking for a space for your next project?"
        description="Tell us what you are shooting and whether a studio space or a vintage property fits the scene."
        button-label="Start an inquiry"
    />
@endsection
