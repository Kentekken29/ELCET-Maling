@extends('layouts.guest')

@section('title', 'Forgot password')

@section('content')
    <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
        <div class="mb-6">
            <p class="text-sm font-medium text-muted-foreground">Account recovery</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Forgot your password?</h1>
            <p class="mt-2 text-sm text-muted-foreground">Enter your email address and we’ll send you a link to reset your password.</p>
        </div>

        @if (session('status'))
            <p role="status" class="mb-5 rounded-md border border-primary/20 bg-primary/5 px-3 py-2 text-sm text-foreground">{{ session('status') }}</p>
        @endif

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div class="space-y-2">
                <label for="email" class="text-sm font-medium">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email" class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                @error('email') <p class="text-sm text-destructive">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-sm transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                Send password reset link
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-muted-foreground">
            Remember your password?
            <a href="{{ route('login') }}" class="font-medium text-foreground underline-offset-4 hover:underline">Log in</a>
        </p>
    </section>
@endsection
