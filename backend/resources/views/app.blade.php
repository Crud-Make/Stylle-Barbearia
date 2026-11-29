<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="application-name" content="{{ config('marca.nome_completo') }}">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        {{-- Favicon, ícone e manifesto da marca desta instalação (config/marca.php). --}}
        <link rel="icon" href="/marcas/{{ config('marca.slug') }}/favicon.ico" sizes="any">
        <link rel="apple-touch-icon" href="/marcas/{{ config('marca.slug') }}/apple-touch-icon.png">

        {{-- App do barbeiro (PWA): no endereço próprio dele e no Meu painel do sistema completo. --}}
        @if (config('app.area') === 'barbeiro' || request()->routeIs('meu.*'))
            <link rel="manifest" href="/marcas/{{ config('marca.slug') }}/barbeiro.webmanifest">
            <meta name="theme-color" content="#0a0a0a">
            <meta name="mobile-web-app-capable" content="yes">
            <meta name="apple-mobile-web-app-capable" content="yes">
            <meta name="apple-mobile-web-app-title" content="{{ config('marca.nome') }} Barbeiro">
            <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
        @endif

        @fonts

        @viteReactRefresh
        @vite(['src/app.css', 'src/app.tsx', "src/pages/{$page['component']}.tsx"])
        <x-inertia::head>
            <title>{{ config('marca.nome_completo') }}</title>
        </x-inertia::head>
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
