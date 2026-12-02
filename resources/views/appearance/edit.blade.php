@extends('layouts.app')

@section('title', 'Appearance')

@section('content')
    <div class="mb-8">
        <p class="mb-2 text-sm font-medium text-muted-foreground">Workspace / Preferences</p>
        <h1 class="text-3xl font-semibold tracking-tight">Appearance</h1>
        <p class="mt-2 text-sm text-muted-foreground">Choose how the workspace looks on this device.</p>
    </div>

    <section class="max-w-3xl rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8" aria-labelledby="theme-heading">
        <div class="mb-6">
            <h2 id="theme-heading" class="font-semibold">Theme</h2>
            <p class="mt-1 text-sm text-muted-foreground">Your selection is saved in this browser.</p>
        </div>

        <div class="grid gap-4 sm:grid-cols-3" role="group" aria-label="Choose a theme">
            <button type="button" data-appearance-option="light" aria-pressed="false" class="flex flex-col gap-3 rounded-lg border border-border bg-background p-4 text-left transition-colors hover:bg-accent aria-pressed:border-primary aria-pressed:bg-accent aria-pressed:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                <span class="flex size-10 items-center justify-center rounded-full border border-border bg-card text-foreground" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5">
                        <circle cx="12" cy="12" r="4" />
                        <path stroke-linecap="round" d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42" />
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-medium">Light</span>
                    <span class="mt-1 block text-xs text-muted-foreground">Use the light theme.</span>
                </span>
            </button>

            <button type="button" data-appearance-option="dark" aria-pressed="false" class="flex flex-col gap-3 rounded-lg border border-border bg-background p-4 text-left transition-colors hover:bg-accent aria-pressed:border-primary aria-pressed:bg-accent aria-pressed:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                <span class="flex size-10 items-center justify-center rounded-full border border-border bg-card text-foreground" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z" />
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-medium">Dark</span>
                    <span class="mt-1 block text-xs text-muted-foreground">Use the dark theme.</span>
                </span>
            </button>

            <button type="button" data-appearance-option="system" aria-pressed="false" class="flex flex-col gap-3 rounded-lg border border-border bg-background p-4 text-left transition-colors hover:bg-accent aria-pressed:border-primary aria-pressed:bg-accent aria-pressed:text-accent-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                <span class="flex size-10 items-center justify-center rounded-full border border-border bg-card text-foreground" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-5">
                        <rect width="18" height="13" x="3" y="3" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-5v5" />
                    </svg>
                </span>
                <span>
                    <span class="block text-sm font-medium">System</span>
                    <span class="mt-1 block text-xs text-muted-foreground">Match your device setting.</span>
                </span>
            </button>
        </div>
        <p class="sr-only" aria-live="polite" data-appearance-status></p>
    </section>
@endsection
