@extends('layouts.app')

@section('title', 'Selected Certificates')

@section('content')
    <style>
        @media print {
            .certificate-print-page:not(:last-child) {
                break-after: page;
            }

            .certificate-print-page {
                break-inside: avoid-page;
            }
        }
    </style>

    <div class="mb-6 flex items-center justify-between gap-4 print:hidden">
        <div>
            <a href="{{ route('certificates.index') }}" class="text-sm font-medium text-muted-foreground hover:text-foreground">← All certificates</a>
            <p class="mt-2 text-sm text-muted-foreground">{{ $certificateCount }} {{ \Illuminate\Support\Str::plural('certificate', $certificateCount) }} selected. Choose Print, then select Save as PDF.</p>
        </div>
        <button type="button" onclick="window.print()" class="inline-flex h-10 items-center justify-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground shadow-sm transition-colors hover:opacity-90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Print certificates</button>
    </div>

    <div class="grid gap-8">
        @foreach ($certificates as $certificate)
            <article class="certificate-print-page mx-auto w-full max-w-4xl rounded-xl border-4 border-double border-primary/40 bg-card px-8 py-12 text-center shadow-sm sm:px-16 sm:py-16 print:max-w-none print:rounded-none print:border-black print:bg-white print:px-12 print:py-16 print:text-black print:shadow-none">
                <p class="text-sm font-semibold uppercase tracking-[0.3em] text-muted-foreground print:text-gray-700">Certificate of Completion</p>
                <div class="mx-auto my-8 h-px w-24 bg-primary/40 print:bg-gray-400"></div>
                <p class="text-base text-muted-foreground print:text-gray-700">This certificate is proudly presented to</p>
                <h1 class="mt-4 text-4xl font-semibold tracking-tight sm:text-5xl">{{ $certificate->enrollment->student->name }}</h1>
                <p class="mx-auto mt-6 max-w-2xl text-base leading-7 text-muted-foreground print:text-gray-700">for successfully completing</p>
                <h2 class="mt-2 text-2xl font-semibold">{{ $certificate->enrollment->course->title }}</h2>
                <p class="mt-2 text-sm text-muted-foreground print:text-gray-700">instructed by {{ $certificate->enrollment->course->instructor->name }}</p>
                <div class="mx-auto mt-12 grid max-w-xl gap-8 border-t border-border pt-6 sm:grid-cols-2 print:border-gray-400">
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground print:text-gray-600">Date issued</p>
                        <p class="mt-2 font-medium">{{ $certificate->issued_at->format('F j, Y') }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium uppercase tracking-wide text-muted-foreground print:text-gray-600">Certificate number</p>
                        <p class="mt-2 font-medium">CERT-{{ str_pad((string) $certificate->id, 6, '0', STR_PAD_LEFT) }}</p>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
@endsection
