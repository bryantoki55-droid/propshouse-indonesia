@extends('layouts.app')

@section('title', 'Organization')

@section('meta_description', 'Organization — how Propshouse Indonesia is organised across company leadership, Studio Rental, and Property Rental.')

@section('content')
    @php
        $media = config('propshouse.media');
        $organization = config('propshouse.organization');
    @endphp

    {{-- ORGANIZATION HERO --}}
    <section class="border-b border-line bg-paper" aria-labelledby="organization-hero-heading">
        <div class="site-container py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-12 items-center gap-x-6 gap-y-10">
                <div class="col-span-12 lg:col-span-6 lg:col-start-7 lg:row-start-1">
                    <p class="type-kicker">Organization</p>
                    <h1 id="organization-hero-heading" class="type-display mt-5">
                        The company,
                        <em class="block italic">organised around spaces.</em>
                    </h1>
                    <p class="type-lead mt-6 max-w-xl">{{ $organization['hero_summary'] }}</p>
                    <p class="mt-4 max-w-xl text-[15px] leading-relaxed text-ash">
                        General company matters and each rental service have a clear route through the contact page.
                    </p>
                    <div class="mt-8">
                        <x-button href="#areas" variant="outline" arrow>Explore areas of focus</x-button>
                    </div>
                </div>

                <div class="col-span-12 sm:col-span-8 lg:col-span-5 lg:col-start-1 lg:row-start-1">
                    <x-media-image :media="$media['organization_hero']" loading="eager" />
                </div>
            </div>
        </div>
    </section>

    {{-- AREAS OF FOCUS --}}
    <section id="areas" class="scroll-mt-20 border-b border-line bg-white lg:scroll-mt-24" aria-labelledby="areas-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-5">
                <div class="col-span-12 lg:col-span-6">
                    <x-section-label text="Areas of focus" />
                    <h2 id="areas-heading" class="type-h2 mt-4">
                        How the company <em class="italic">is organised.</em>
                    </h2>
                </div>
                <p class="col-span-12 type-body lg:col-span-4 lg:col-start-9">
                    Three areas connect the company’s work: company leadership and general matters, Studio Rental, and Property Rental.
                </p>
            </div>

            <div class="mt-10 border-b border-ink/20 lg:mt-14">
                @foreach ($organization['areas'] as $area)
                    @php
                        $areaHref = route($area['route'], $area['query'] ?? []).'#'.$area['fragment'];
                    @endphp
                    <a
                        href="{{ $areaHref }}"
                        class="group grid grid-cols-12 items-start gap-x-6 gap-y-3 rounded-[2px] border-t border-ink/20 py-7 lg:py-9"
                    >
                        <h3 class="col-span-12 type-h3 text-[1.85rem] underline-offset-4 group-hover:underline sm:col-span-5 lg:col-span-4 lg:text-[2.15rem]">
                            {{ $area['title'] }}
                        </h3>
                        <p class="col-span-12 text-[15px] leading-relaxed text-ash sm:col-span-7 lg:col-span-5">
                            {{ $area['description'] }}
                        </p>
                        <span class="col-span-12 inline-flex items-center gap-2 text-[12px] font-bold uppercase tracking-[0.08em] text-ink sm:col-span-12 lg:col-span-2 lg:col-start-11 lg:justify-self-end lg:pt-2">
                            <span>{{ $area['link_label'] }}</span>
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="size-4 shrink-0 transition-transform duration-200 group-hover:translate-x-0.5" aria-hidden="true">
                                <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- PROFILES AND STRUCTURE --}}
    <section class="border-b border-line bg-chalk" aria-labelledby="profiles-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                <div class="col-span-12 lg:col-span-6">
                    <x-section-label :text="$organization['profiles_title']" />
                    <h2 id="profiles-heading" class="type-h2 mt-4 max-w-lg">
                        The people behind <em class="italic">the company.</em>
                    </h2>
                </div>

                <div class="col-span-12 lg:col-span-5 lg:col-start-8 lg:pt-2">
                    <p class="type-body">{{ $organization['profiles_note'] }}</p>
                    <div class="mt-7">
                        <x-button :href="route('contact').'#contact-form'" variant="outline" arrow>Contact the company</x-button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTACT CTA --}}
    <x-contact-cta
        label="Contact"
        title="Let’s route your question to the right area."
        description="Tell us whether your inquiry concerns Studio Rental, Property Rental, or general company matters."
        button-label="Start an inquiry"
    />
@endsection
