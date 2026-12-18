@props([
    'label' => 'Start a conversation',
    'title' => 'Let’s find the right space for your next production.',
    'description' => 'Tell us whether you need a studio space or a vintage property, and we’ll direct your inquiry to the right area.',
    'buttonLabel' => 'Start an inquiry',
    'href' => null,
    'buttonVariant' => null,
    'tone' => 'dark',
])

@php
    $isDark = $tone === 'dark';
    $resolvedButton = $buttonVariant ?? ($isDark ? 'light' : 'primary');
@endphp

<section
    {{ $attributes->merge(['class' => $isDark ? 'bg-ink text-chalk' : 'border-t border-line bg-paper text-ink']) }}
    aria-labelledby="contact-cta-heading"
>
    <div class="site-container py-16 sm:py-20 lg:py-24">
        <div class="grid grid-cols-12 items-end gap-x-6 gap-y-8">
            <div class="col-span-12 lg:col-span-7">
                <x-section-label :text="$label" :theme="$isDark ? 'dark' : 'light'" />
                <h2
                    id="contact-cta-heading"
                    class="type-h2 mt-4 max-w-2xl {{ $isDark ? 'text-chalk' : 'text-ink' }}"
                >
                    {{ $title }}
                </h2>
            </div>

            <div class="col-span-12 sm:col-span-8 lg:col-span-4 lg:col-start-9">
                <p class="text-[15px] leading-relaxed sm:text-base {{ $isDark ? 'text-chalk/70' : 'text-ash' }}">{{ $description }}</p>
                <div class="mt-7">
                    <x-button :href="$href ?? route('contact').'#contact-form'" :variant="$resolvedButton" arrow>{{ $buttonLabel }}</x-button>
                </div>
            </div>
        </div>
    </div>
</section>
