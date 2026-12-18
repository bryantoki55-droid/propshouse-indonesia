@props(['text', 'theme' => 'light'])

<p {{ $attributes->merge(['class' => 'type-kicker '.($theme === 'dark' ? '!text-chalk/65' : '')]) }}>
    {{ $text }}
</p>
