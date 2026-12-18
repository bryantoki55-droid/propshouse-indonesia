<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#111110">

    <title>@yield('title', 'Company Profile') &mdash; {{ config('propshouse.company.name') }}</title>
    <meta name="description" content="@yield('meta_description', config('propshouse.company.description'))">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col bg-chalk font-sans text-ink">
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-[2px] focus:bg-ink focus:px-4 focus:py-3 focus:text-sm focus:font-semibold focus:text-chalk focus:ring-2 focus:ring-ink focus:ring-offset-2 focus:ring-offset-chalk"
    >
        Skip to content
    </a>

    <x-site-header />

    <main id="main-content" class="flex-1" tabindex="-1">
        @yield('content')
    </main>

    <x-site-footer />
</body>
</html>
