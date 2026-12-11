@extends('layouts.guest')

@section('title', 'Log in')

@section('content')
    <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
        <div class="mb-6">
            <p class="text-sm font-medium text-muted-foreground">Welcome back</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Log in to your account</h1>
            <p class="mt-2 text-sm text-muted-foreground">Enter your email and password to continue.</p>
        </div>

        @if (session('status'))
            <p role="status" class="mb-5 rounded-md border border-primary/20 bg-primary/5 px-3 py-2 text-sm text-foreground">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
            @csrf
            <div class="space-y-2">
                <label for="email" class="text-sm font-medium">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                @error('email') <p class="text-sm text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label for="password" class="text-sm font-medium">Password</label>
                <div class="relative">
                    <input id="password" name="password" type="password" required autocomplete="current-password" data-password-input class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 pr-11 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                    <button type="button" data-password-toggle aria-controls="password" aria-label="Show password" aria-pressed="false" class="absolute inset-y-0 right-0 inline-flex w-10 items-center justify-center rounded-r-md text-muted-foreground transition-colors hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                        <svg data-password-show-icon viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                            <circle cx="12" cy="12" r="3" />
                        </svg>
                        <svg data-password-hide-icon hidden viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 21 21 3M10.6 10.6a2 2 0 0 0 2.8 2.8M9.9 5.2A10.9 10.9 0 0 1 12 5c6 0 9.5 7 9.5 7a16 16 0 0 1-3.2 4.1M6.6 6.6C3.9 8.4 2.5 12 2.5 12s3.5 6 9.5 6c1.2 0 2.3-.3 3.3-.8" />
                        </svg>
                    </button>
                </div>
                @error('password') <p class="text-sm text-destructive">{{ $message }}</p> @enderror
                <p class="text-right text-sm">
                    <a href="{{ route('password.request') }}" class="font-medium text-foreground underline-offset-4 hover:underline">Forgot password?</a>
                </p>
            </div>
            <label for="remember" class="flex items-center gap-2 text-sm text-muted-foreground">
                <input id="remember" name="remember" type="checkbox" value="1" class="size-4 rounded border-input accent-primary">
                Remember me
            </label>
            <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-sm transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                Log in
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-muted-foreground">
            Don’t have an account?
            <a href="{{ route('register') }}" class="font-medium text-foreground underline-offset-4 hover:underline">Sign up</a>
        </p>
    </section>
@endsection
