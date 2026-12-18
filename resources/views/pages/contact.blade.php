@extends('layouts.app')

@section('title', 'Contact')

@section('meta_description', 'Contact Propshouse Indonesia — send a Studio Rental, Property Rental, or general company inquiry.')

@section('content')
    @php
        $contact = config('propshouse.contact');
        $routes = [
            ['title' => 'Studio Rental', 'description' => 'Studio spaces and arranged environments for film, photography, and editorial shoots.', 'service' => 'studio-rental'],
            ['title' => 'Property Rental', 'description' => 'Vintage properties and period interiors used as production settings.', 'service' => 'property-rental'],
            ['title' => 'General & company', 'description' => 'Company matters, profile requests, and other questions.', 'service' => 'general'],
        ];
    @endphp

    {{-- CONTACT HERO --}}
    <section class="border-b border-line bg-chalk" aria-labelledby="contact-hero-heading">
        <div class="site-container pb-10 pt-12 sm:pb-12 sm:pt-16 lg:pb-14 lg:pt-20">
            <div class="grid grid-cols-12 items-end gap-x-6 gap-y-6">
                <div class="col-span-12 lg:col-span-7">
                    <p class="type-kicker">Contact</p>
                    <h1 id="contact-hero-heading" class="type-display mt-5">
                        Tell us what you’re
                        <em class="block italic">shooting.</em>
                    </h1>
                </div>

                <div class="col-span-12 sm:col-span-8 lg:col-span-4 lg:col-start-9 lg:pb-1">
                    <p class="type-lead">{{ $contact['hero_summary'] }}</p>
                </div>
            </div>
        </div>
    </section>

    {{-- CONTACT DETAILS + INQUIRY FORM --}}
    <section class="border-b border-line bg-paper" aria-labelledby="contact-details-heading">
        <div class="site-container section-pad">
            <div class="grid grid-cols-12 gap-x-6 gap-y-12">
                <div class="col-span-12 lg:col-span-4">
                    <x-section-label text="Contact details" />
                    <h2 id="contact-details-heading" class="type-h2 mt-4 max-w-xs">
                        Reach the <em class="italic">right desk.</em>
                    </h2>
                    <p class="mt-6 max-w-sm text-[15px] leading-relaxed text-ash">
                        {{ $contact['details_note'] }}
                    </p>

                    <dl class="mt-8 border-t border-ink/25">
                        @foreach ($routes as $routeItem)
                            <div class="border-b border-line py-4">
                                <dt class="text-[15px] font-semibold text-ink">{{ $routeItem['title'] }}</dt>
                                <dd class="mt-1.5 text-sm leading-relaxed text-ash">{{ $routeItem['description'] }}</dd>
                            </div>
                        @endforeach
                    </dl>
                </div>

                <div id="contact-form" class="col-span-12 scroll-mt-24 lg:col-span-7 lg:col-start-6">
                    <div class="rounded-[2px] border border-line bg-white p-5 sm:p-8 lg:p-10">
                        <x-section-label text="Inquiry form" />
                        <h2 class="type-h2 mt-4 text-[2rem] sm:text-[2.35rem]">Send an inquiry</h2>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-ash">
                            {{ $contact['form_note'] }}
                        </p>

                        @if (session('status'))
                            <div role="status" class="mt-6 rounded-[2px] bg-ink px-4 py-3.5 text-sm leading-relaxed text-chalk">
                                {{ session('status') }}
                            </div>
                        @endif

                        @if ($errors->any())
                            <div role="alert" class="mt-6 rounded-[2px] border border-ink/25 bg-paper px-4 py-3.5 text-sm leading-relaxed text-ink">
                                Please review the highlighted fields below and submit the form again.
                            </div>
                        @endif

                        <form action="{{ route('contact.submit') }}" method="POST" class="mt-8 grid grid-cols-1 gap-x-5 gap-y-6 sm:grid-cols-2" novalidate>
                            @csrf

                            <div>
                                <label for="name" class="field-label">Full name <span class="font-normal text-ash" aria-hidden="true">*</span></label>
                                <input
                                    id="name"
                                    name="name"
                                    type="text"
                                    value="{{ old('name') }}"
                                    autocomplete="name"
                                    required
                                    placeholder="Your full name"
                                    @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                                    class="field-input @error('name') !border-ink @enderror"
                                >
                                @error('name')
                                    <p id="name-error" class="mt-2 text-[13px] leading-snug text-ink">Please enter your name.</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="field-label">Email address <span class="font-normal text-ash" aria-hidden="true">*</span></label>
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    autocomplete="email"
                                    required
                                    placeholder="name@example.com"
                                    @error('email') aria-invalid="true" aria-describedby="email-error" @enderror
                                    class="field-input @error('email') !border-ink @enderror"
                                >
                                @error('email')
                                    <p id="email-error" class="mt-2 text-[13px] leading-snug text-ink">Please enter a valid email address.</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="field-label">Phone number <span class="font-normal text-ash">(optional)</span></label>
                                <input
                                    id="phone"
                                    name="phone"
                                    type="tel"
                                    value="{{ old('phone') }}"
                                    autocomplete="tel"
                                    placeholder="+62"
                                    @error('phone') aria-invalid="true" aria-describedby="phone-error" @enderror
                                    class="field-input @error('phone') !border-ink @enderror"
                                >
                                @error('phone')
                                    <p id="phone-error" class="mt-2 text-[13px] leading-snug text-ink">Please check the phone number.</p>
                                @enderror
                            </div>

                            <div>
                                <label for="inquiry_type" class="field-label">Inquiry type <span class="font-normal text-ash" aria-hidden="true">*</span></label>
                                <select
                                    id="inquiry_type"
                                    name="inquiry_type"
                                    required
                                    @error('inquiry_type') aria-invalid="true" aria-describedby="inquiry-type-error" @enderror
                                    class="field-input @error('inquiry_type') !border-ink @enderror"
                                >
                                    @foreach ($inquiryTypes as $value => $label)
                                        <option value="{{ $value }}" @selected(old('inquiry_type', $selectedInquiry) === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                                @error('inquiry_type')
                                    <p id="inquiry-type-error" class="mt-2 text-[13px] leading-snug text-ink">Please choose an inquiry type.</p>
                                @enderror
                            </div>

                            <div class="sm:col-span-2">
                                <label for="message" class="field-label">Message <span class="font-normal text-ash" aria-hidden="true">*</span></label>
                                <textarea
                                    id="message"
                                    name="message"
                                    rows="6"
                                    required
                                    placeholder="Tell us about the production, preferred dates, and the space you have in mind."
                                    @error('message') aria-invalid="true" aria-describedby="message-error" @enderror
                                    class="field-input resize-y @error('message') !border-ink @enderror"
                                >{{ old('message') }}</textarea>
                                @error('message')
                                    <p id="message-error" class="mt-2 text-[13px] leading-snug text-ink">Please add a short message about your inquiry.</p>
                                @enderror
                            </div>

                            <div class="flex justify-end sm:col-span-2">
                                <x-button type="submit" variant="primary" arrow class="w-full sm:w-auto">Send inquiry</x-button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INQUIRY GUIDE --}}
    <section class="bg-chalk" aria-labelledby="inquiry-guide-heading">
        <div class="site-container py-14 sm:py-16 lg:py-20">
            <div class="grid grid-cols-12 gap-x-6 gap-y-8">
                <div class="col-span-12 lg:col-span-4">
                    <x-section-label text="Before you write" />
                    <h2 id="inquiry-guide-heading" class="type-h2 mt-4">
                        A useful <em class="italic">inquiry.</em>
                    </h2>
                    <p class="mt-4 max-w-sm text-[15px] leading-relaxed text-ash">{{ $contact['guide_note'] }}</p>
                </div>

                <div class="col-span-12 grid gap-x-8 gap-y-7 sm:grid-cols-3 lg:col-span-7 lg:col-start-6">
                    @foreach ($routes as $routeItem)
                        <div class="border-t border-ink/25 pt-5">
                            <h3 class="type-h3 text-[1.5rem]">{{ $routeItem['title'] }}</h3>
                            <p class="mt-2.5 text-sm leading-relaxed text-ash">{{ $routeItem['description'] }}</p>
                            <a href="{{ route('contact', ['service' => $routeItem['service']]).'#contact-form' }}" class="link-arrow group mt-4">
                                Start this inquiry
                                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endsection
