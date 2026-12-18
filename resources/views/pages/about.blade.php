@extends('layouts.app')

@section('title', 'About Us')

@section('meta_description', 'About Propshouse Indonesia — a company focused on vintage-themed film production properties and studio spaces for film and photography productions.')

@section('content')
    @php
        $media = config('propshouse.media');
        $company = config('propshouse.company');
        $about = config('propshouse.about');
        $capabilities = config('propshouse.capabilities');
        $organization = config('propshouse.organization');
    @endphp

    {{-- ABOUT HERO --}}
    <section class="border-b border-line bg-chalk" aria-labelledby="about-hero-heading">
        <div class="site-container pb-10 pt-12 sm:pb-12 sm:pt-16 lg:pb-14 lg:pt-20">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-8">
                <div class="col-span-12 lg:col-span-8">
                    <p class="type-kicker">About Propshouse Indonesia</p>
                    <h1 id="about-hero-heading" class="type-display mt-5">
                        The company behind
                        <em class="block italic">the spaces.</em>
                    </h1>
                </div>

                <div class="col-span-12 sm:col-span-8 lg:col-span-4 lg:pb-1">
                    <p class="type-lead">{{ $about['hero_summary'] }}</p>
                </div>
            </div>

            <div class="mt-10 sm:mt-12">
                <x-media-image :media="$media['about_hero']" loading="eager" />
            </div>
        </div>
    </section>

    {{-- COMPANY OVERVIEW --}}
    <section class="border-b border-line bg-white" aria-labelledby="overview-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                <div class="col-span-12 lg:col-span-5">
                    <x-section-label text="Company overview" />
                    <h2 id="overview-heading" class="type-h2 mt-4 max-w-md">
                        A clear view of <em class="italic">the company.</em>
                    </h2>
                    <p class="type-body mt-6 max-w-lg">{{ $about['overview'] }}</p>
                </div>

                <div class="col-span-12 lg:col-span-6 lg:col-start-7">
                    <p class="font-display text-[1.6rem] font-medium leading-[1.28] tracking-[-0.025em] text-ink sm:text-[1.9rem]">
                        {{ $about['focus_statement'] }}
                    </p>

                    <dl class="mt-9 border-t border-line">
                        <div class="grid grid-cols-12 gap-x-4 gap-y-1 border-b border-line py-4">
                            <dt class="type-kicker col-span-12 sm:col-span-4">Company name</dt>
                            <dd class="col-span-12 text-[15px] leading-relaxed text-ink sm:col-span-8">{{ $company['name'] }}</dd>
                        </div>
                        <div class="grid grid-cols-12 gap-x-4 gap-y-1 border-b border-line py-4">
                            <dt class="type-kicker col-span-12 sm:col-span-4">Base</dt>
                            <dd class="col-span-12 text-[15px] leading-relaxed text-ink sm:col-span-8">{{ $company['base'] }}</dd>
                        </div>
                        <div class="grid grid-cols-12 gap-x-4 gap-y-1 border-b border-line py-4">
                            <dt class="type-kicker col-span-12 sm:col-span-4">Primary focus</dt>
                            <dd class="col-span-12 text-[15px] leading-relaxed text-ink sm:col-span-8">{{ $company['focus'] }}</dd>
                        </div>
                        <div class="grid grid-cols-12 gap-x-4 gap-y-1 border-b border-line py-4">
                            <dt class="type-kicker col-span-12 sm:col-span-4">Rental capabilities</dt>
                            <dd class="col-span-12 text-[15px] leading-relaxed text-ink sm:col-span-8">
                                {{ collect($capabilities)->pluck('title')->join(' and ') }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- BACKGROUND AND DIRECTION --}}
    <section class="border-b border-line bg-paper" aria-labelledby="background-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 items-start gap-x-6 gap-y-10">
                <div class="col-span-12 sm:col-span-6 lg:col-span-5">
                    <x-media-image :media="$media['about_side']" />
                </div>

                <div class="col-span-12 lg:col-span-6 lg:col-start-7 lg:pt-3">
                    <x-section-label text="Background & direction" />
                    <h2 id="background-heading" class="type-h2 mt-4 max-w-lg">
                        Built around spaces with a sense of period.
                    </h2>
                    <p class="type-body mt-6 max-w-xl">{{ $about['background_intro'] }}</p>

                    <div class="mt-9 border-t border-ink/20">
                        <div class="border-b border-ink/20 py-5">
                            <h3 class="type-h3 text-[1.4rem]">Company background</h3>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ash">{{ $about['background_note'] }}</p>
                        </div>
                        <div class="border-b border-ink/20 py-5">
                            <h3 class="type-h3 text-[1.4rem]">Vision &amp; mission</h3>
                            <p class="mt-2 max-w-xl text-sm leading-relaxed text-ash">{{ $about['direction_note'] }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- WHAT THE COMPANY OFFERS --}}
    <section class="border-b border-line bg-chalk" aria-labelledby="offer-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-5">
                <div class="col-span-12 lg:col-span-7">
                    <x-section-label text="What we offer" />
                    <h2 id="offer-heading" class="type-h2 mt-4">
                        Two ways to work <em class="italic">with us.</em>
                    </h2>
                </div>
                <p class="col-span-12 type-body lg:col-span-4 lg:col-start-9">
                    Whether a production needs a studio environment or a period property, each rental path starts with a conversation about the scene.
                </p>
            </div>

            <div class="mt-10 grid gap-x-12 gap-y-10 lg:mt-14 lg:grid-cols-2">
                @foreach ($capabilities as $capability)
                    <article class="border-t border-ink/30 pt-6">
                        <h3 class="type-h3 text-[2rem] sm:text-[2.35rem]">
                            {{ $capability['title'] }}
                        </h3>
                        <p class="type-body mt-5 max-w-xl">{{ $capability['summary'] }}</p>

                        <dl class="mt-7 border-t border-line">
                            @foreach ($capability['details'] as $detail)
                                <div class="grid grid-cols-12 gap-x-4 gap-y-1 border-b border-line py-3">
                                    <dt class="type-kicker col-span-12 sm:col-span-4">{{ $detail['label'] }}</dt>
                                    <dd class="col-span-12 text-sm leading-relaxed text-ink sm:col-span-8">{{ $detail['value'] }}</dd>
                                </div>
                            @endforeach
                        </dl>

                        <div class="mt-6">
                            <a href="{{ route($capability['route']).'#'.$capability['fragment'] }}" class="link-arrow group">
                                Explore {{ $capability['title'] }}
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ORGANIZATION PREVIEW --}}
    <section class="bg-ink text-chalk" aria-labelledby="team-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-8">
                <div class="col-span-12 lg:col-span-7">
                    <x-section-label text="Organization" theme="dark" />
                    <h2 id="team-heading" class="type-h2 mt-4 max-w-xl text-chalk">
                        The people and areas <em class="italic">behind the company.</em>
                    </h2>
                </div>
                <p class="col-span-12 text-[15px] leading-relaxed text-chalk/70 sm:col-span-8 lg:col-span-4 lg:col-start-9">
                    {{ $organization['hero_summary'] }} Leadership, Studio Rental, and Property Rental each have a clear point of contact.
                </p>
            </div>

            <div class="mt-10 grid gap-x-8 gap-y-8 border-t border-chalk/15 pt-8 md:grid-cols-3 lg:mt-14">
                @foreach ($organization['areas'] as $area)
                    @php
                        $areaHref = route($area['route'], $area['query'] ?? []).'#'.$area['fragment'];
                    @endphp
                    <a href="{{ $areaHref }}" class="group block rounded-[2px] focus-visible:ring-chalk focus-visible:ring-offset-ink">
                        <h3 class="type-h3 text-[1.7rem] text-chalk">
                            {{ $area['title'] }}
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-chalk/70">{{ $area['description'] }}</p>
                        <span class="mt-5 inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.08em] text-chalk">
                            <span class="underline-offset-4 group-hover:underline">{{ $area['link_label'] }}</span>
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="size-4 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">
                                <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                <a href="{{ route('organization') }}" class="inline-flex rounded-[2px] text-[12px] font-bold uppercase tracking-[0.08em] text-chalk underline underline-offset-4 hover:decoration-2 focus-visible:ring-chalk focus-visible:ring-offset-ink">
                    View the organization page
                </a>
            </div>
        </div>
    </section>

    {{-- CONTACT CTA --}}
    <x-contact-cta
        tone="paper"
        label="Contact"
        title="Have a production in mind?"
        description="Tell us what you are shooting and whether you need a studio space or a vintage property."
        button-label="Contact us"
    />
@endsection
