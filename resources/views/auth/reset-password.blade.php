@extends('layouts.guest')

@section('title', 'Reset password')

@section('content')
    <section class="rounded-xl border border-border bg-card p-6 shadow-sm sm:p-8">
        <div class="mb-6">
            <p class="text-sm font-medium text-muted-foreground">Account recovery</p>
            <h1 class="mt-1 text-2xl font-semibold tracking-tight">Set a new password</h1>
            <p class="mt-2 text-sm text-muted-foreground">Choose a new password for your account.</p>
        </div>

        <form method="POST" action="{{ route('password.update') }}" class="space-y-5">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <div class="space-y-2">
                <label for="email" class="text-sm font-medium">Email address</label>
                <input id="email" name="email" type="email" value="{{ old('email', $email) }}" required autocomplete="email" class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                @error('email') <p class="text-sm text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label for="password" class="text-sm font-medium">New password</label>
                <input id="password" name="password" type="password" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                <p class="text-xs text-muted-foreground">Use at least 8 characters.</p>
                @error('password') <p class="text-sm text-destructive">{{ $message }}</p> @enderror
            </div>
            <div class="space-y-2">
                <label for="password_confirmation" class="text-sm font-medium">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required minlength="8" autocomplete="new-password" class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
            </div>
            <button type="submit" class="inline-flex h-10 w-full items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-sm transition-opacity hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                Reset password
            </button>
        </form>

        <p class="mt-6 text-center text-sm text-muted-foreground">
            <a href="{{ route('login') }}" class="font-medium text-foreground underline-offset-4 hover:underline">Back to log in</a>
        </p>
    </section>
@endsection
