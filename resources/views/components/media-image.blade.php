@props(['media', 'ratioClass' => null, 'loading' => 'lazy', 'variant' => 'editorial', 'index' => null])

@php
    $src = $media['src'] ?? null;
    $ratio = $ratioClass ?? ($media['ratio_class'] ?? 'aspect-[4/3]');
    $isDark = ($media['tone'] ?? 'light') === 'dark';
    $alt = $media['alt'] ?? 'Propshouse Indonesia';
    $label = $media['label'] ?? null;
    $note = $media['note'] ?? null;
    $displayIndex = $index ?? ($media['index'] ?? null);
    $isProjectPlate = $variant === 'project' && $displayIndex;
    $caption = $media['caption'] ?? null;
@endphp

<figure {{ $attributes->merge(['class' => 'w-full']) }}>
    @if ($src)
        <div class="relative w-full overflow-hidden rounded-[2px] bg-fog {{ $ratio }}">
            <img
                src="{{ asset($src) }}"
                alt="{{ $alt }}"
                loading="{{ $loading }}"
                class="absolute inset-0 h-full w-full object-cover"
            >
        </div>
    @else
        <div
            class="plate {{ $isProjectPlate ? 'plate-index' : 'plate-mark' }} relative isolate w-full overflow-hidden rounded-[2px] {{ $isDark ? 'bg-ink text-chalk' : 'bg-fog text-ink' }} {{ $ratio }}"
            role="img"
            aria-label="{{ $alt }}"
            @if ($isProjectPlate) data-index="{{ $displayIndex }}" @endif
        >
            <div class="absolute left-5 top-5 inline-flex bg-white px-3 py-2 sm:left-6 sm:top-6 sm:px-3.5 sm:py-2.5">
                <img
                    src="{{ asset('images/propshouse-logo.jpg') }}"
                    alt=""
                    width="1077"
                    height="198"
                    loading="{{ $loading }}"
                    class="h-3.5 w-auto sm:h-4"
                >
            </div>

            @if ($isProjectPlate)
                <div class="absolute inset-x-5 bottom-5 sm:inset-x-6 sm:bottom-6">
                    @if ($label)
                        <p class="font-display text-[1.55rem] font-extrabold leading-none tracking-[-0.035em] sm:text-[1.9rem]">{{ $label }}</p>
                    @endif
                    @if ($note)
                        <p class="mt-2 archive-meta {{ $isDark ? 'text-chalk/65' : 'text-ash' }}">{{ $note }}</p>
                    @endif
                </div>
            @else
                <div class="absolute inset-x-5 bottom-5 sm:inset-x-7 sm:bottom-7">
                    @if ($label)
                        <p class="max-w-[17rem] font-display text-[clamp(1.75rem,2.8vw,2.45rem)] font-extrabold leading-[0.98] tracking-[-0.035em]">
                            {{ $label }}
                        </p>
                    @endif
                    @if ($note)
                        <p class="mt-2.5 archive-meta {{ $isDark ? 'text-chalk/65' : 'text-ash' }}">{{ $note }}</p>
                    @endif
                </div>
            @endif
        </div>
    @endif

    @if ($caption)
        <figcaption class="mt-3 archive-meta text-ash">{{ $caption }}</figcaption>
    @endif
</figure>
