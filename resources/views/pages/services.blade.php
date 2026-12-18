@extends('layouts.app')

@section('title', 'Our Services')

@section('meta_description', 'Our Services — Studio Rental and Property Rental from Propshouse Indonesia: vintage-themed studio spaces and period-character properties for film and photography productions.')

@section('content')
    @php
        $media = config('propshouse.media');
    @endphp

    {{-- SERVICES HERO --}}
    <section class="bg-ink text-chalk" aria-labelledby="services-hero-heading">
        <div class="site-container pb-14 pt-12 sm:pb-16 sm:pt-16 lg:pb-20 lg:pt-20">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-10">
                <div class="col-span-12 lg:col-span-7">
                    <x-section-label text="Our services" theme="dark" />
                    <h1 id="services-hero-heading" class="type-display mt-5 text-chalk">
                        Two ways to
                        <em class="block italic">set the scene.</em>
                    </h1>
                </div>

                <div class="col-span-12 sm:col-span-8 lg:col-span-4 lg:col-start-9">
                    <p class="text-[1.0625rem] leading-[1.7] text-chalk/75 sm:text-lg">
                        From a studio environment arranged for a shoot to a period property used as a production location, each service gives film and photography teams a space with vintage character.
                    </p>

                    <ul class="mt-8 border-t border-chalk/20">
                        @foreach ($capabilities as $capability)
                            <li class="border-b border-chalk/20">
                                <a
                                    href="#{{ $capability['key'] }}"
                                    class="group flex items-center justify-between gap-4 py-4 rounded-[2px] focus-visible:ring-chalk focus-visible:ring-offset-ink"
                                >
                                    <span class="font-display text-[1.55rem] font-bold leading-none tracking-[-0.03em] text-chalk underline-offset-4 group-hover:underline">{{ $capability['title'] }}</span>
                                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="size-4 shrink-0 text-chalk/60 transition-transform duration-200 group-hover:translate-y-0.5 group-hover:text-chalk" aria-hidden="true">
                                        <path d="M8 2.5v11M4 9.5l4 4 4-4" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- STUDIO RENTAL + PROPERTY RENTAL --}}
    @foreach ($capabilities as $capability)
        @php
            $isStudio = $loop->first;
            $itemMedia = $media[$capability['media']];
            $inquiryHref = route('contact', ['service' => $capability['key']]).'#contact-form';
        @endphp

        <section
            id="{{ $capability['key'] }}"
            class="scroll-mt-20 border-b border-line lg:scroll-mt-24 {{ $isStudio ? 'bg-chalk' : 'bg-paper' }}"
            aria-labelledby="{{ $capability['key'] }}-heading"
        >
            <div class="site-container section-pad">
                <div class="grid grid-cols-12 items-end gap-x-6 gap-y-5">
                    <div class="col-span-12 lg:col-span-5">
                        <x-section-label :text="'Service / '.$capability['title']" />
                        <h2 id="{{ $capability['key'] }}-heading" class="type-h2 mt-4">
                            {{ $capability['title'] }}
                        </h2>
                    </div>
                    <p class="col-span-12 type-body lg:col-span-6 lg:col-start-7">
                        {{ $capability['summary'] }}
                    </p>
                </div>

                <div class="mt-10 lg:mt-12">
                    <x-media-image :media="$itemMedia" ratio-class="aspect-[4/3] sm:aspect-[16/9] lg:aspect-[21/9]" />
                </div>

                <div class="mt-10 grid grid-cols-12 gap-x-6 gap-y-10">
                    <dl class="col-span-12 border-t border-ink/25 sm:grid sm:grid-cols-3 lg:col-span-7 lg:grid-cols-3">
                        @foreach ($capability['details'] as $detail)
                            <div class="border-b border-line py-5 sm:border-b-0 sm:border-r sm:border-line sm:pr-5 sm:last:border-r-0 lg:pr-6">
                                <dt class="type-kicker">{{ $detail['label'] }}</dt>
                                <dd class="mt-2.5 text-[15px] leading-relaxed text-ink">{{ $detail['value'] }}</dd>
                            </div>
                        @endforeach
                    </dl>

                    <div class="col-span-12 lg:col-span-4 lg:col-start-9 lg:justify-self-end lg:pt-5">
                        <x-button :href="$inquiryHref" variant="primary" arrow class="w-full sm:w-auto">Inquire about {{ $capability['title'] }}</x-button>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    {{-- SERVICE COMPARISON --}}
    <section class="bg-ink text-chalk" aria-labelledby="service-details-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 gap-x-6 gap-y-10">
                <div class="col-span-12 lg:col-span-4">
                    <x-section-label text="At a glance" theme="dark" />
                    <h2 id="service-details-heading" class="type-h2 mt-4 max-w-sm text-chalk">
                        Choosing between <em class="italic">the two.</em>
                    </h2>
                    <p class="mt-5 max-w-sm text-[15px] leading-relaxed text-chalk/70">
                        A simple side-by-side of what each rental service is for and how to start an inquiry.
                    </p>
                </div>

                <div class="col-span-12 lg:col-span-7 lg:col-start-6">
                    <div class="hidden grid-cols-12 gap-5 border-b border-chalk/30 pb-4 md:grid">
                        <span class="col-span-3 type-kicker text-chalk/65">Detail</span>
                        <span class="col-span-4 font-display text-[1.5rem] font-bold leading-none tracking-[-0.03em] text-chalk">Studio Rental</span>
                        <span class="col-span-5 font-display text-[1.5rem] font-bold leading-none tracking-[-0.03em] text-chalk">Property Rental</span>
                    </div>

                    <dl>
                        @foreach ($comparison as $row)
                            <div class="grid grid-cols-12 gap-x-5 gap-y-3 border-b border-chalk/15 py-5">
                                <dt class="type-label col-span-12 text-chalk/65 md:col-span-3">{{ $row['label'] }}</dt>

                                <dd class="col-span-12 sm:col-span-6 md:col-span-4">
                                    <span class="mb-1.5 block type-kicker text-chalk/65 md:hidden">Studio Rental</span>
                                    <span class="text-[15px] leading-relaxed text-chalk/90">{{ $row['studio'] }}</span>
                                </dd>

                                <dd class="col-span-12 sm:col-span-6 md:col-span-5">
                                    <span class="mb-1.5 block type-kicker text-chalk/65 md:hidden">Property Rental</span>
                                    <span class="text-[15px] leading-relaxed text-chalk/90">{{ $row['property'] }}</span>
                                </dd>
                            </div>
                        @endforeach
                    </dl>
                </div>
            </div>
        </div>
    </section>

    {{-- INQUIRY CTA --}}
    <x-contact-cta
        tone="paper"
        label="Inquiry"
        title="Tell us what the scene needs."
        description="Share the production, preferred dates, and whether you are looking for a studio space or a vintage property."
        button-label="Start an inquiry"
        :href="route('contact').'#contact-form'"
    />
@endsection
