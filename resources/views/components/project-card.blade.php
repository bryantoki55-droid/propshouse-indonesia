@props(['project', 'media', 'frameClass' => 'lg:col-span-6', 'ratioClass' => null, 'eager' => false])

<article {{ $attributes->merge(['class' => 'col-span-12 '.$frameClass]) }}>
    <a
        href="{{ route('projects.show', $project['slug']) }}"
        class="group block rounded-[2px]"
    >
        <x-media-image
            :media="$media"
            :ratio-class="$ratioClass"
            :loading="$eager ? 'eager' : 'lazy'"
            variant="project"
            :index="$project['index'] ?? null"
        />

        <div class="mt-4 flex items-start justify-between gap-5 border-t border-ink/15 pt-4">
            <h3 class="font-display text-[1.5rem] font-bold leading-[1.05] tracking-[-0.03em] text-ink underline-offset-4 group-hover:underline sm:text-[1.7rem]">
                {{ $project['title'] }}
            </h3>
            <span class="mt-1 inline-flex size-8 shrink-0 items-center justify-center rounded-full border border-ink/20 text-ink transition-colors duration-200 group-hover:border-ink group-hover:bg-ink group-hover:text-chalk" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="1.5" class="size-3.5">
                    <path d="M4.5 11.5l7-7M6 4.5h5.5V10" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </span>
        </div>
    </a>
</article>
