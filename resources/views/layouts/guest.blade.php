<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title') · {{ config('app.name') }}</title>
        @include('partials.theme-init')
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-background text-foreground">
        <main class="flex min-h-screen items-center justify-center px-4 py-12">
            <div class="w-full max-w-md">
                <a href="{{ route('login') }}" class="mb-8 flex items-center justify-center gap-3">
                    <span class="flex size-10 items-center justify-center rounded-lg bg-primary text-sm font-bold tracking-tight text-primary-foreground shadow-sm" aria-hidden="true">
                        OE
                    </span>
                    <span class="text-left">
                        <span class="block text-lg font-semibold tracking-tight">{{ config('app.name') }}</span>
                        <span class="block text-[10px] font-medium uppercase tracking-[0.16em] text-muted-foreground">Learning Management System</span>
                    </span>
                </a>
                @yield('content')
                <p class="mt-8 text-center text-xs text-muted-foreground">{{ config('app.name') }} · Learning Management System</p>
            </div>
        </main>
    </body>
</html>
