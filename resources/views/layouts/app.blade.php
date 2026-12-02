<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', 'Overview') · {{ config('app.name') }}</title>
        @include('partials.theme-init')
        @fonts
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen">
        <div class="min-h-screen lg:flex">
            <aside class="hidden w-64 shrink-0 flex-col border-r border-border bg-card lg:flex print:hidden">
                <a href="{{ route('dashboard') }}" class="flex h-16 items-center gap-3 border-b border-border px-6">
                    <span class="flex size-9 items-center justify-center rounded-lg bg-primary text-xs font-bold tracking-tight text-primary-foreground shadow-sm" aria-hidden="true">
                        OE
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold tracking-tight">{{ config('app.name') }}</span>
                        <span class="block truncate text-[10px] font-medium uppercase tracking-[0.12em] text-muted-foreground">Learning Management</span>
                    </span>
                </a>

                <nav class="flex-1 space-y-6 px-3 py-6" aria-label="Main navigation">
                    <div>
                        <p class="px-3 pb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground">Workspace</p>
                        <div class="space-y-1">
                            <a href="{{ route('dashboard') }}" @class([
                                'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
                                'bg-accent text-accent-foreground' => request()->routeIs('dashboard'),
                                'text-muted-foreground hover:bg-accent hover:text-accent-foreground' => ! request()->routeIs('dashboard'),
                            ])>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                                    <rect width="7" height="9" x="3" y="3" rx="1" /><rect width="7" height="5" x="14" y="3" rx="1" /><rect width="7" height="9" x="14" y="12" rx="1" /><rect width="7" height="5" x="3" y="16" rx="1" />
                                </svg>
                                Overview
                            </a>
                            <a href="{{ route('courses.index') }}" @class([
                                'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
                                'bg-accent text-accent-foreground' => request()->routeIs('courses.*'),
                                'text-muted-foreground hover:bg-accent hover:text-accent-foreground' => ! request()->routeIs('courses.*'),
                            ])>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                                    <path d="M3 6.75 8.25 3l5.25 3.75v7.5L8.25 18 3 14.25v-7.5Z" />
                                    <path d="m8.25 10.5 5.25-3.75 7.5 5.25v7.5l-5.25 3.75-7.5-5.25v-7.5Z" />
                                    <path d="M13.5 6.75 18.75 3 21 4.5v7.5l-5.25 3.75" />
                                </svg>
                                Courses
                            </a>
                            <a href="{{ route('enrollments.index') }}" @class([
                                'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
                                'bg-accent text-accent-foreground' => request()->routeIs('enrollments.*'),
                                'text-muted-foreground hover:bg-accent hover:text-accent-foreground' => ! request()->routeIs('enrollments.*'),
                            ])>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2m16 0v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75M14 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                                </svg>
                                Enrollments
                            </a>
                            <a href="{{ route('certificates.index') }}" @class([
                                'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
                                'bg-accent text-accent-foreground' => request()->routeIs('certificates.*'),
                                'text-muted-foreground hover:bg-accent hover:text-accent-foreground' => ! request()->routeIs('certificates.*'),
                            ])>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 3.75h7.5L19 8.25v12A1.75 1.75 0 0 1 17.25 22h-10.5A1.75 1.75 0 0 1 5 20.25V5.5a1.75 1.75 0 0 1 1.75-1.75Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M14 4v5h5m-10 4h6m-6 3h6" />
                                </svg>
                                Certificates
                            </a>
                            <a href="{{ route('students.index') }}" @class([
                                'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
                                'bg-accent text-accent-foreground' => request()->routeIs('students.*'),
                                'text-muted-foreground hover:bg-accent hover:text-accent-foreground' => ! request()->routeIs('students.*'),
                            ])>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                                    <circle cx="9" cy="8" r="3" /><path stroke-linecap="round" stroke-linejoin="round" d="M3.5 20v-1.5A4.5 4.5 0 0 1 8 14h2a4.5 4.5 0 0 1 4.5 4.5V20m2-12a3 3 0 0 1 0 6m1 2h.5a3.5 3.5 0 0 1 3.5 3.5V20" />
                                </svg>
                                Students
                            </a>
                            <a href="{{ route('archive.index') }}" @class([
                                'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
                                'bg-accent text-accent-foreground' => request()->routeIs('archive.*'),
                                'text-muted-foreground hover:bg-accent hover:text-accent-foreground' => ! request()->routeIs('archive.*'),
                            ])>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5h18v12H3v-12Zm-1-4h20v4H2v-4Zm7 8h6" />
                                </svg>
                                Archive
                            </a>
                        </div>
                    </div>
                    <div>
                        <p class="px-3 pb-2 text-xs font-medium uppercase tracking-wide text-muted-foreground">Preferences</p>
                        <div class="space-y-1">
                            <a href="{{ route('appearance.edit') }}" @class([
                                'flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors',
                                'bg-accent text-accent-foreground' => request()->routeIs('appearance.*'),
                                'text-muted-foreground hover:bg-accent hover:text-accent-foreground' => ! request()->routeIs('appearance.*'),
                            ])>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-4" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2M5.64 5.64l1.42 1.42m9.88 9.88 1.42 1.42M3 12h2m14 0h2M5.64 18.36l1.42-1.42m9.88-9.88 1.42-1.42M16 12a4 4 0 1 1-8 0 4 4 0 0 1 8 0Z" />
                                </svg>
                                Appearance
                            </a>
                        </div>
                    </div>
                </nav>

                <div class="border-t border-border p-4">
                    <div class="flex items-center gap-3 rounded-md bg-muted p-3">
                        <a href="{{ route('profile.edit') }}" aria-label="Edit profile" class="flex size-9 shrink-0 items-center justify-center rounded-full bg-background text-xs font-semibold text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">
                            {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                        </a>
                        <div class="min-w-0 flex-1">
                            <a href="{{ route('profile.edit') }}" class="block truncate text-sm font-medium hover:underline">{{ auth()->user()->name }}</a>
                            <p class="truncate text-xs text-muted-foreground">{{ auth()->user()->email }}</p>
                        </div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-md px-2 py-1.5 text-xs font-medium text-muted-foreground transition-colors hover:bg-background hover:text-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Log out</button>
                        </form>
                    </div>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <header class="flex h-16 items-center justify-between border-b border-border bg-card px-4 sm:px-6 lg:px-8 print:hidden">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm font-semibold lg:hidden">
                        <span class="flex size-8 items-center justify-center rounded-md bg-primary text-[10px] font-bold tracking-tight text-primary-foreground" aria-hidden="true">
                            OE
                        </span>
                        {{ config('app.name') }}
                    </a>
                    <p class="hidden text-sm text-muted-foreground lg:block">Learning Management System</p>
                    <div class="flex items-center gap-3">
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 rounded-md focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" aria-label="Edit profile">
                            <span class="hidden text-sm font-medium sm:inline">{{ auth()->user()->name }}</span>
                            <span class="flex size-9 items-center justify-center rounded-full border border-border bg-background text-xs font-semibold">{{ strtoupper(substr(auth()->user()->name, 0, 2)) }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="lg:hidden">
                            @csrf
                            <button type="submit" class="rounded-md border border-input bg-background px-3 py-2 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Log out</button>
                        </form>
                    </div>
                </header>

                <nav class="flex gap-2 overflow-x-auto border-b border-border bg-card px-4 py-2 lg:hidden print:hidden" aria-label="Mobile navigation">
                    <a href="{{ route('dashboard') }}" class="whitespace-nowrap rounded-md px-3 py-2 text-sm {{ request()->routeIs('dashboard') ? 'bg-accent font-medium text-accent-foreground' : 'text-muted-foreground' }}">Overview</a>
                    <a href="{{ route('courses.index') }}" class="whitespace-nowrap rounded-md px-3 py-2 text-sm {{ request()->routeIs('courses.*') ? 'bg-accent font-medium text-accent-foreground' : 'text-muted-foreground' }}">Courses</a>
                    <a href="{{ route('enrollments.index') }}" class="whitespace-nowrap rounded-md px-3 py-2 text-sm {{ request()->routeIs('enrollments.*') ? 'bg-accent font-medium text-accent-foreground' : 'text-muted-foreground' }}">Enrollments</a>
                    <a href="{{ route('certificates.index') }}" class="whitespace-nowrap rounded-md px-3 py-2 text-sm {{ request()->routeIs('certificates.*') ? 'bg-accent font-medium text-accent-foreground' : 'text-muted-foreground' }}">Certificates</a>
                    <a href="{{ route('students.index') }}" class="whitespace-nowrap rounded-md px-3 py-2 text-sm {{ request()->routeIs('students.*') ? 'bg-accent font-medium text-accent-foreground' : 'text-muted-foreground' }}">Students</a>
                    <a href="{{ route('archive.index') }}" class="whitespace-nowrap rounded-md px-3 py-2 text-sm {{ request()->routeIs('archive.*') ? 'bg-accent font-medium text-accent-foreground' : 'text-muted-foreground' }}">Archive</a>
                    <a href="{{ route('appearance.edit') }}" class="whitespace-nowrap rounded-md px-3 py-2 text-sm {{ request()->routeIs('appearance.*') ? 'bg-accent font-medium text-accent-foreground' : 'text-muted-foreground' }}">Appearance</a>
                </nav>

                <main class="mx-auto w-full max-w-7xl px-4 py-8 sm:px-6 lg:px-8 print:max-w-none print:p-0">
                    @if (session('success'))
                        <div role="status" class="mb-6 rounded-lg border border-border bg-card px-4 py-3 text-sm text-foreground shadow-sm print:hidden">
                            {{ session('success') }}
                        </div>
                    @endif
                    @yield('content')
                </main>
            </div>
        </div>
    </body>
</html>
