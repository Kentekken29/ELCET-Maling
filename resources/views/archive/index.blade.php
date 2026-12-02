@extends('layouts.app')

@section('title', 'Archive')

@section('content')
    <div class="mb-8">
        <p class="mb-2 text-sm font-medium text-muted-foreground">Workspace / Archive</p>
        <h1 class="text-3xl font-semibold tracking-tight">Archive</h1>
        <p class="mt-2 text-sm text-muted-foreground">Restore archived records at any time. Archiving preserves their data and relationships.</p>
    </div>

    <section class="overflow-hidden rounded-xl border border-border bg-card shadow-sm" data-archive-tabs>
        <nav class="flex gap-2 overflow-x-auto border-b border-border px-5 py-3" role="tablist" aria-label="Archived records">
            <button type="button" id="archive-tab-certificates" role="tab" aria-selected="true" aria-controls="archive-panel-certificates" tabindex="0" data-archive-tab="certificates" class="whitespace-nowrap rounded-md bg-accent px-3 py-2 text-sm font-medium text-accent-foreground">Certificates</button>
            <button type="button" id="archive-tab-courses" role="tab" aria-selected="false" aria-controls="archive-panel-courses" tabindex="-1" data-archive-tab="courses" class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium text-muted-foreground hover:bg-accent hover:text-accent-foreground">Courses</button>
            <button type="button" id="archive-tab-enrollments" role="tab" aria-selected="false" aria-controls="archive-panel-enrollments" tabindex="-1" data-archive-tab="enrollments" class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium text-muted-foreground hover:bg-accent hover:text-accent-foreground">Enrollments</button>
            <button type="button" id="archive-tab-students" role="tab" aria-selected="false" aria-controls="archive-panel-students" tabindex="-1" data-archive-tab="students" class="whitespace-nowrap rounded-md px-3 py-2 text-sm font-medium text-muted-foreground hover:bg-accent hover:text-accent-foreground">Students</button>
        </nav>

        <div id="archive-panel-certificates" role="tabpanel" aria-labelledby="archive-tab-certificates" data-archive-panel="certificates">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[720px] text-left text-sm">
                    <thead class="bg-muted/50 text-xs font-medium uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th scope="col" class="px-5 py-3">Certificate</th>
                            <th scope="col" class="px-5 py-3">Student</th>
                            <th scope="col" class="px-5 py-3">Course</th>
                            <th scope="col" class="px-5 py-3">Issued</th>
                            <th scope="col" class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($certificates as $certificate)
                            <tr>
                                <td class="px-5 py-4 font-medium">CERT-{{ str_pad((string) $certificate->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-4">{{ $certificate->enrollment->student->name }}</td>
                                <td class="px-5 py-4 text-muted-foreground">{{ $certificate->enrollment->course->title }}</td>
                                <td class="px-5 py-4 text-muted-foreground">{{ $certificate->issued_at->format('M j, Y') }}</td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="{{ route('certificates.restore', $certificate) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Restore</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5"><div class="px-5 py-12 text-center text-sm text-muted-foreground"><span class="mb-2 block text-2xl" aria-hidden="true">📁</span>No archived records found.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($certificates->hasPages())
                <div class="border-t border-border px-5 py-4">{{ $certificates->links() }}</div>
            @endif
        </div>

        <div id="archive-panel-courses" role="tabpanel" aria-labelledby="archive-tab-courses" data-archive-panel="courses" hidden>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-muted/50 text-xs font-medium uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th scope="col" class="px-5 py-3">Course Name</th>
                            <th scope="col" class="px-5 py-3">Enrollment Count</th>
                            <th scope="col" class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($courses as $course)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-medium">{{ $course->title }}</p>
                                    <p class="mt-1 text-xs text-muted-foreground">{{ $course->code }}</p>
                                </td>
                                <td class="px-5 py-4">{{ $course->enrollments_count }}</td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="{{ route('courses.restore', $course) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Unarchive</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="3"><div class="px-5 py-12 text-center text-sm text-muted-foreground"><span class="mb-2 block text-2xl" aria-hidden="true">📁</span>No archived records found.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($courses->hasPages())
                <div class="border-t border-border px-5 py-4">{{ $courses->links() }}</div>
            @endif
        </div>

        <div id="archive-panel-enrollments" role="tabpanel" aria-labelledby="archive-tab-enrollments" data-archive-panel="enrollments" hidden>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[560px] text-left text-sm">
                    <thead class="bg-muted/50 text-xs font-medium uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th scope="col" class="px-5 py-3">Student</th>
                            <th scope="col" class="px-5 py-3">Course</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td class="px-5 py-4">{{ $enrollment->student->name }}</td>
                                <td class="px-5 py-4">{{ $enrollment->course->title }}</td>
                                <td class="px-5 py-4"><span class="inline-flex items-center rounded-full bg-secondary px-2.5 py-0.5 text-xs font-medium text-secondary-foreground">{{ ucfirst($enrollment->status) }}</span></td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="{{ route('enrollments.restore', $enrollment) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Restore</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="px-5 py-12 text-center text-sm text-muted-foreground"><span class="mb-2 block text-2xl" aria-hidden="true">📁</span>No archived records found.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($enrollments->hasPages())
                <div class="border-t border-border px-5 py-4">{{ $enrollments->links() }}</div>
            @endif
        </div>

        <div id="archive-panel-students" role="tabpanel" aria-labelledby="archive-tab-students" data-archive-panel="students" hidden>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[640px] text-left text-sm">
                    <thead class="bg-muted/50 text-xs font-medium uppercase tracking-wide text-muted-foreground">
                        <tr>
                            <th scope="col" class="px-5 py-3">Student</th>
                            <th scope="col" class="px-5 py-3">Enrollments</th>
                            <th scope="col" class="px-5 py-3">Status</th>
                            <th scope="col" class="px-5 py-3 text-right">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse ($students as $student)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-medium">{{ $student->name }}</p>
                                    <p class="mt-1 text-xs text-muted-foreground">{{ $student->email }}</p>
                                </td>
                                <td class="px-5 py-4">{{ $student->enrollments_count }}</td>
                                <td class="px-5 py-4"><span class="inline-flex items-center rounded-full bg-secondary px-2.5 py-0.5 text-xs font-medium text-secondary-foreground">Inactive</span></td>
                                <td class="px-5 py-4 text-right">
                                    <form method="POST" action="{{ route('students.reactivate', $student) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Reactivate</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4"><div class="px-5 py-12 text-center text-sm text-muted-foreground"><span class="mb-2 block text-2xl" aria-hidden="true">📁</span>No archived records found.</div></td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($students->hasPages())
                <div class="border-t border-border px-5 py-4">{{ $students->links() }}</div>
            @endif
        </div>
    </section>
@endsection
