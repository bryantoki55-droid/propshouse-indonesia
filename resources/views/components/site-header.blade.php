<header
    x-data="{ open: false }"
    x-on:keydown.escape.window="open = false"
    class="sticky top-0 z-40 border-b border-line bg-chalk"
>
    <div class="site-container">
        <div class="flex h-[72px] items-center justify-between gap-6 lg:h-[84px]">
            <a href="{{ route('home') }}" class="shrink-0 rounded-[2px]" aria-label="Propshouse Indonesia — Home">
                <img
                    src="{{ asset('images/propshouse-logo.jpg') }}"
                    alt="Propshouse Indonesia"
                    width="1077"
                    height="198"
                    class="h-7 w-auto sm:h-8 lg:h-9"
                >
            </a>

            <nav class="hidden items-center gap-7 lg:flex xl:gap-9" aria-label="Primary">
                @foreach (config('propshouse.navigation') as $item)
                    @php $active = request()->routeIs($item['active']); @endphp
                    <a
                        href="{{ route($item['route']) }}"
                        @if ($active) aria-current="page" @endif
                        class="relative py-1 text-sm font-medium transition-colors {{ $active ? 'text-ink after:absolute after:inset-x-0 after:-bottom-0.5 after:h-px after:bg-ink' : 'text-ash hover:text-ink' }}"
                    >
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden shrink-0 xl:block">
                <x-button :href="route('contact').'#contact-form'" variant="primary" class="!h-10 !px-4 !text-[11px]">Start an inquiry</x-button>
            </div>

            <button
                type="button"
                class="inline-flex h-10 items-center gap-2.5 rounded-[2px] border border-ink/20 px-3.5 text-sm font-medium text-ink lg:hidden"
                x-on:click="open = !open"
                aria-controls="mobile-navigation"
                aria-expanded="false"
                :aria-expanded="open.toString()"
            >
                <span x-text="open ? 'Close' : 'Menu'">Menu</span>
                <span class="relative block h-3 w-4" aria-hidden="true">
                    <span class="absolute left-0 top-0.5 h-px w-full bg-current"></span>
                    <span class="absolute bottom-0.5 left-0 h-px w-full bg-current"></span>
                </span>
            </button>
        </div>
    </div>

    <div id="mobile-navigation" x-cloak x-show="open" class="border-t border-line bg-chalk lg:hidden">
        <nav class="site-container py-6" aria-label="Mobile">
            <ul class="divide-y divide-line border-b border-line">
                @foreach (config('propshouse.navigation') as $item)
                    @php $active = request()->routeIs($item['active']); @endphp
                    <li>
                        <a
                            href="{{ route($item['route']) }}"
                            x-on:click="open = false"
                            @if ($active) aria-current="page" @endif
                            class="flex items-center justify-between gap-4 py-4 font-display text-[1.55rem] font-bold leading-none tracking-[-0.03em] {{ $active ? 'text-ink' : 'text-ash' }}"
                        >
                            <span>{{ $item['label'] }}</span>
                            <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="size-4 {{ $active ? 'text-ink' : 'text-muted' }}" aria-hidden="true">
                                <path d="M2.5 8h11M9.5 4l4 4-4 4" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </a>
                    </li>
                @endforeach
            </ul>

            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <x-button :href="route('projects.index')" variant="outline" class="w-full sm:w-auto">View projects</x-button>
                <x-button :href="route('contact').'#contact-form'" variant="primary" arrow class="w-full sm:w-auto">Start an inquiry</x-button>
            </div>
        </nav>
    </div>
</header>
