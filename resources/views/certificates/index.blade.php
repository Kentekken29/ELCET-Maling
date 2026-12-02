@extends('layouts.app')

@section('title', 'Certificates')

@section('content')
    <div class="mb-8">
        <p class="mb-2 text-sm font-medium text-muted-foreground">Workspace / Certificates</p>
        <h1 class="text-3xl font-semibold tracking-tight">Certificates</h1>
        <p class="mt-2 text-sm text-muted-foreground">View and print certificates issued to students who completed their courses.</p>
    </div>

    @if ($errors->any())
        <div role="alert" class="mb-6 rounded-lg border border-destructive/40 bg-card px-4 py-3 text-sm text-destructive">
            {{ $errors->first() }}
        </div>
    @endif

    <section
        class="overflow-hidden rounded-xl border border-border bg-card shadow-sm"
        data-certificate-selection
        data-filter-search="{{ $search }}"
        data-filter-course="{{ $courseId }}"
        data-filter-issue-date="{{ $issueDate }}"
        data-filtered-total="{{ $certificates->total() }}"
        data-user-id="{{ auth()->id() }}"
        data-clear-selection="{{ session('clear_certificate_selection') ? 'true' : 'false' }}"
    >
        <div class="border-b border-border px-5 py-4">
            <h2 class="text-base font-semibold">Issued certificates</h2>
            <p class="mt-1 text-sm text-muted-foreground">{{ $certificates->total() }} {{ \Illuminate\Support\Str::plural('certificate', $certificates->total()) }} in total</p>
        </div>
        <form method="GET" action="{{ route('certificates.index') }}" class="grid gap-3 border-b border-border p-5 sm:grid-cols-2 xl:grid-cols-4" data-certificate-filters>
            <div class="space-y-2 xl:col-span-2">
                <label for="certificate-search" class="text-sm font-medium">Search certificates</label>
                <input id="certificate-search" name="search" type="search" value="{{ $search }}" placeholder="Student name or certificate ID" autocomplete="off" class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" data-certificate-search>
            </div>
            <div class="space-y-2">
                <label for="certificate-course" class="text-sm font-medium">Course</label>
                <select id="certificate-course" name="course_id" class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" data-certificate-filter>
                    <option value="">All courses</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected((string) $courseId === (string) $course->id)>{{ $course->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-2">
                <label for="certificate-issue-date" class="text-sm font-medium">Issue date</label>
                <select id="certificate-issue-date" name="issue_date" class="h-10 w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" data-certificate-filter>
                    <option value="">All dates</option>
                    @foreach ($issueDates as $date)
                        <option value="{{ $date }}" @selected($issueDate === $date)>{{ \Illuminate\Support\Carbon::parse($date)->format('M j, Y') }}</option>
                    @endforeach
                </select>
            </div>
            @if ($search !== '' || $courseId || $issueDate)
                <div class="sm:col-span-2 xl:col-span-4">
                    <a href="{{ route('certificates.index') }}" class="text-sm font-medium text-muted-foreground underline-offset-4 hover:text-foreground hover:underline">Clear filters</a>
                </div>
            @endif
        </form>

        <div class="sticky top-0 z-10 hidden items-center justify-between gap-4 border-b border-border bg-accent px-5 py-3 shadow-sm" data-certificate-bulk-bar hidden>
            <div>
                <p class="text-sm font-medium" data-certificate-selection-count aria-live="polite"></p>
                <p class="text-xs text-muted-foreground">Download opens a print-ready page where you can save the certificates as PDF.</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <form method="POST" action="{{ route('certificates.bulk-print') }}" target="_blank" data-certificate-bulk-form="print">
                    @csrf
                    <button type="submit" class="inline-flex h-9 items-center rounded-md bg-primary px-3 text-sm font-medium text-primary-foreground shadow-sm hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Download Selected</button>
                </form>
                <form method="POST" action="{{ route('certificates.bulk-revoke') }}" data-certificate-bulk-form="archive">
                    @csrf
                    @method('PATCH')
                    <button type="submit" class="inline-flex h-9 items-center rounded-md border border-destructive/40 bg-background px-3 text-sm font-medium text-destructive shadow-sm hover:bg-destructive/10 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Archive Selected</button>
                </form>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[880px] text-left text-sm">
                <thead class="bg-muted/50 text-xs font-medium uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th scope="col" class="w-12 px-5 py-3">
                            <input type="checkbox" class="size-4 rounded border-input accent-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" aria-label="Select all certificates matching the current filters" data-certificate-select-all @disabled($certificates->isEmpty())>
                        </th>
                        <th scope="col" class="px-5 py-3">Preview</th>
                        <th scope="col" class="px-5 py-3">Certificate</th>
                        <th scope="col" class="px-5 py-3">Student</th>
                        <th scope="col" class="px-5 py-3">Course</th>
                        <th scope="col" class="px-5 py-3">Issued</th>
                        <th scope="col" class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-border">
                    @forelse ($certificates as $certificate)
                        <tr class="transition-colors hover:bg-muted/40">
                            <td class="px-5 py-4">
                                <input type="checkbox" value="{{ $certificate->id }}" class="size-4 rounded border-input accent-primary focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring" aria-label="Select certificate CERT-{{ str_pad((string) $certificate->id, 6, '0', STR_PAD_LEFT) }}" data-certificate-row-selection>
                            </td>
                            <td class="px-5 py-4">
                                <img src="{{ asset('images/certificate-preview.svg') }}" alt="Certificate template preview" width="50" height="35" loading="lazy" class="h-[35px] w-[50px] rounded-md object-cover shadow-sm">
                            </td>
                            <td class="px-5 py-4 font-medium">CERT-{{ str_pad((string) $certificate->id, 6, '0', STR_PAD_LEFT) }}</td>
                            <td class="px-5 py-4">{{ $certificate->enrollment->student->name }}</td>
                            <td class="px-5 py-4 text-muted-foreground">{{ $certificate->enrollment->course->title }}</td>
                            <td class="px-5 py-4 whitespace-nowrap text-muted-foreground">{{ $certificate->issued_at->format('M j, Y') }}</td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap justify-end gap-2">
                                    <a href="{{ route('certificates.show', $certificate) }}" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">View certificate</a>
                                    <form method="POST" action="{{ route('certificates.archive', $certificate) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Archive</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-12 text-center">
                                @if ($search !== '' || $courseId || $issueDate)
                                    <p class="font-medium">No certificates match these filters</p>
                                    <p class="mt-1 text-sm text-muted-foreground">Try a different search or clear your filters.</p>
                                    <a href="{{ route('certificates.index') }}" class="mt-4 inline-flex h-9 items-center rounded-md border border-input bg-background px-3 text-sm font-medium shadow-sm hover:bg-accent">Clear filters</a>
                                @else
                                    <p class="font-medium">No certificates issued</p>
                                    <p class="mt-1 text-sm text-muted-foreground">Certificates become available when an enrollment reaches 100% completion.</p>
                                    <a href="{{ route('enrollments.index') }}" class="mt-4 inline-flex h-9 items-center rounded-md border border-input bg-background px-3 text-sm font-medium shadow-sm hover:bg-accent">View enrollments</a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($certificates->hasPages())
            <div class="border-t border-border px-5 py-4">{{ $certificates->links() }}</div>
        @endif
    </section>
@endsection
