<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? 'Laravel & PHP Developer | Livewire Specialist' }}</title>

        <meta name="description" content="{{ $metaDescription ?? 'Laravel & PHP specialist crafting elegant web applications with Livewire.' }}">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

        <!-- Styles / Scripts -->
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif

        @livewireStyles
    </head>
    <body class="bg-background text-foreground antialiased scroll-smooth">
        <div class="min-h-screen flex flex-col">
            <x-navigation />

            <main class="flex-1">
               {{ $slot }}
            </main>

            <x-footer />
        </div>

        @livewireScripts
    </body>
</html>
