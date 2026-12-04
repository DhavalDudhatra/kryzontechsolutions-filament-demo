<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Inline script to detect system dark mode preference and apply it immediately --}}
    <script>
        (function() {
            const appearance = '{{ $appearance ?? 'system' }}';

            if (appearance === 'system') {
                const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                if (prefersDark) {
                    document.documentElement.classList.add('dark');
                }
            }
        })();
    </script>

    {{-- Document background is owned by design-system.css. --}}

    <meta name="description" content="{{ config('app.description', config('app.name', 'KryzonMart')) }}">
    {{-- Semantic colors live in design-system.css. --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ config('app.name', 'KryzonMart') }}">
    <meta property="og:description" content="{{ config('app.description', config('app.name', 'KryzonMart')) }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/svg+xml" href="{{ config('app.favicon', asset('kryzonmart-favicon.svg')) }}">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png">

    @fonts

    <script>
        window.__APP_NAME__ = @json(config('app.name'));
    </script>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.tsx', "resources/js/pages/{$page['component']}.tsx"])
    <x-inertia::head>
        <title>{{ config('app.name', 'KryzonMart') }}</title>
    </x-inertia::head>
</head>

<body class="font-sans antialiased">
    <x-inertia::app />
</body>

</html>
