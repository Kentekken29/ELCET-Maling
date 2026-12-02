@extends('layouts.app')

@section('title', 'Enrollments')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="mb-2 text-sm font-medium text-muted-foreground">Workspace / Enrollments</p>
            <h1 class="text-3xl font-semibold tracking-tight">Enrollments</h1>
            <p class="mt-2 text-sm text-muted-foreground">Track learner registrations and course progress.</p>
        </div>
        <a href="{{ route('enrollments.create') }}" class="inline-flex h-10 items-center justify-center gap-2 rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-sm transition-colors hover:opacity-90">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="size-4" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14m-7-7h14" /></svg>
            Add enrollment
        </a>
    </div>

    <section class="overflow-hidden rounded-xl border border-border bg-card shadow-sm">
        <div class="flex items-center justify-between border-b border-border px-5 py-4">
            <div>
                <h2 class="text-base font-semibold">All enrollments</h2>
                <p class="mt-1 text-sm text-muted-foreground">{{ $enrollments->total() }} {{ \Illuminate\Support\Str::plural('record', $enrollments->total()) }} in total</p>
            </div>
        </div>
        @error('net_amount_paid')
            <p role="alert" class="border-b border-destructive/20 bg-destructive/5 px-5 py-3 text-sm text-destructive">{{ $message }}</p>
        @enderror
        @error('certificate')
            <p role="alert" class="border-b border-destructive/20 bg-destructive/5 px-5 py-3 text-sm text-destructive">{{ $message }}</p>
        @enderror
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1040px] text-left text-sm">
                <thead class="bg-muted/50 text-xs font-medium uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th scope="col" class="px-5 py-3">Student</th>
                        <th scope="col" class="px-5 py-3">Course</th>
                        <th scope="col" class="px-5 py-3">Enrolled</th>
                        <th scope="col" class="px-5 py-3">Progress</th>
                        <th scope="col" class="px-5 py-3">Certificate</th>
                        <th scope="col" class="px-5 py-3 text-right">Net fee</th>
                        <th scope="col" class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($enrollments as $enrollment)
                        <tr class="transition-colors hover:bg-muted/40">
                            <td class="px-5 py-4">
                                <p class="font-medium">{{ $enrollment->student->name }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">{{ $enrollment->student->email }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <p class="font-medium">{{ $enrollment->course->title }}</p>
                                <p class="mt-1 text-xs text-muted-foreground">{{ $enrollment->course->code }} · {{ $enrollment->course->instructor->name }}</p>
                            </td>
                            <td class="px-5 py-4 whitespace-nowrap text-muted-foreground">{{ $enrollment->enrollment_date->format('M j, Y') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="h-2 w-24 overflow-hidden rounded-full bg-secondary" role="progressbar" aria-label="Course progress" aria-valuenow="{{ $enrollment->completion_percentage }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="h-full rounded-full bg-primary" style="width: {{ $enrollment->completion_percentage }}%"></div>
                                    </div>
                                    <span class="text-xs font-medium text-muted-foreground">{{ $enrollment->completion_percentage }}%</span>
                                </div>
                            </td>
                            <td class="px-5 py-4">
                                @if ($enrollment->certificate && ! $enrollment->certificate->is_archived)
                                    <a href="{{ route('certificates.show', $enrollment->certificate) }}" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">View certificate</a>
                                @elseif ($enrollment->certificate?->is_archived)
                                    <a href="{{ route('archive.index') }}" class="text-xs font-medium text-muted-foreground underline-offset-4 hover:underline">Certificate archived</a>
                                @elseif ($enrollment->completion_percentage === 100)
                                    <form method="POST" action="{{ route('certificates.store', $enrollment) }}">
                                        @csrf
                                        <button type="submit" class="inline-flex h-8 items-center rounded-md bg-primary px-2.5 text-xs font-medium text-primary-foreground shadow-sm transition-colors hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Issue certificate</button>
                                    </form>
                                @else
                                    <span class="text-xs text-muted-foreground">Complete course to qualify</span>
                                @endif
                            </td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('enrollments.update', $enrollment) }}" class="flex flex-col items-end gap-2" data-inline-fee-form>
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex items-center justify-end gap-2">
                                        <span class="font-medium tabular-nums" data-fee-display>₱{{ number_format($enrollment->net_amount_paid, 2) }}</span>
                                        <div id="net-fee-editor-{{ $enrollment->id }}" class="relative w-36" data-fee-editor hidden>
                                            <span class="absolute inset-y-0 left-3 flex items-center text-sm text-muted-foreground">₱</span>
                                            <label for="net-fee-{{ $enrollment->id }}" class="sr-only">Net fee for {{ $enrollment->student->name }} in {{ $enrollment->course->title }}</label>
                                            <input id="net-fee-{{ $enrollment->id }}" name="net_amount_paid" type="number" value="{{ number_format($enrollment->net_amount_paid, 2, '.', '') }}" required min="0" max="100000" step="0.01" inputmode="decimal" class="h-9 w-full rounded-md border border-input bg-background py-2 pl-7 pr-3 text-right text-sm tabular-nums shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" data-fee-input>
                                        </div>
                                        <button type="button" class="inline-flex h-8 items-center justify-center gap-1.5 rounded-md border border-input bg-background px-2.5 text-xs font-medium text-foreground shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" aria-label="Edit net fee for {{ $enrollment->student->name }}" aria-expanded="false" aria-controls="net-fee-editor-{{ $enrollment->id }}" data-fee-edit>
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-3.5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 2.651 2.651M7.5 16.5l.75-3.75L17.99 3.01a2.121 2.121 0 0 1 3 3L11.25 15.75 7.5 16.5ZM5 20h14" /></svg>
                                            Edit
                                        </button>
                                    </div>
                                    <div class="flex items-center justify-end gap-2" data-fee-actions hidden>
                                        <button type="submit" class="inline-flex h-8 items-center justify-center rounded-md bg-primary px-3 text-xs font-medium text-primary-foreground shadow-sm transition-colors hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Save</button>
                                        <button type="button" class="inline-flex h-8 items-center justify-center rounded-md border border-input bg-background px-3 text-xs font-medium text-foreground shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" data-fee-cancel>Cancel</button>
                                    </div>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('enrollments.archive', $enrollment) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Archive</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                <p class="font-medium">No enrollments yet</p>
                                <p class="mt-1 text-sm text-muted-foreground">Create an enrollment to start tracking learner progress.</p>
                                <a href="{{ route('enrollments.create') }}" class="mt-4 inline-flex h-9 items-center rounded-md border border-input bg-background px-3 text-sm font-medium shadow-sm hover:bg-accent">Create your first enrollment</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($enrollments->hasPages())
            <div class="border-t border-border px-5 py-4">{{ $enrollments->links() }}</div>
        @endif
    </section>
@endsection
