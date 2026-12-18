@php
    $company = config('propshouse.company');
@endphp

<footer class="border-t border-white/10 bg-ink text-chalk">
    <div class="site-container">
        <div class="grid grid-cols-12 gap-x-6 gap-y-12 border-b border-white/10 py-16 lg:py-20">
            <div class="col-span-12 lg:col-span-5">
                <div class="inline-flex bg-white px-5 py-3.5">
                    <img
                        src="{{ asset('images/propshouse-logo.jpg') }}"
                        alt="Propshouse Indonesia"
                        width="1077"
                        height="198"
                        loading="lazy"
                        class="h-8 w-auto"
                    >
                </div>
                <p class="mt-6 max-w-md text-sm leading-relaxed text-chalk/65">{{ $company['description'] }}</p>
            </div>

            <nav class="col-span-6 sm:col-span-4 lg:col-span-2 lg:col-start-7" aria-label="Footer">
                <h2 class="type-kicker !text-chalk/65">Explore</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    @foreach (config('propshouse.navigation') as $item)
                        <li>
                            <a href="{{ route($item['route']) }}" class="rounded-[2px] text-chalk/75 transition-colors hover:text-chalk focus-visible:ring-chalk focus-visible:ring-offset-ink">
                                {{ $item['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            <div class="col-span-6 sm:col-span-4 lg:col-span-2">
                <h2 class="type-kicker !text-chalk/65">Services</h2>
                <ul class="mt-5 space-y-3 text-sm">
                    @foreach (config('propshouse.capabilities') as $capability)
                        <li>
                            <a href="{{ route('services').'#'.$capability['fragment'] }}" class="rounded-[2px] text-chalk/75 transition-colors hover:text-chalk focus-visible:ring-chalk focus-visible:ring-offset-ink">{{ $capability['title'] }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="col-span-12 sm:col-span-4 lg:col-span-2">
                <h2 class="type-kicker !text-chalk/65">Inquiries</h2>
                <p class="mt-5 text-sm leading-relaxed text-chalk/65">
                    For studio and property rental inquiries, reach our team through the contact page.
                </p>
                <a href="{{ route('contact').'#contact-form' }}" class="group link-arrow mt-4 rounded-[2px] text-chalk focus-visible:ring-chalk focus-visible:ring-offset-ink">
                    Start an inquiry
                    <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </a>
            </div>
        </div>

        <div class="flex flex-col gap-2 py-6 text-xs leading-relaxed text-chalk/55 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $company['name'] }}. All rights reserved.</p>
            <p>Film production properties and studio spaces</p>
        </div>
    </div>
</footer>
