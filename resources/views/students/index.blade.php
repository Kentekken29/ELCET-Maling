@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="mb-8">
        <p class="mb-2 text-sm font-medium text-muted-foreground">Workspace / Students</p>
        <h1 class="text-3xl font-semibold tracking-tight">Students</h1>
        <p class="mt-2 text-sm text-muted-foreground">Manage active student accounts. Deactivated accounts and their enrollment history are retained in Archive.</p>
    </div>

    <section class="overflow-hidden rounded-xl border border-border bg-card shadow-sm">
        <div class="border-b border-border px-5 py-4">
            <h2 class="text-base font-semibold">Active students</h2>
            <p class="mt-1 text-sm text-muted-foreground">{{ $students->total() }} {{ \Illuminate\Support\Str::plural('student', $students->total()) }} in total</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[640px] text-left text-sm">
                <thead class="bg-muted/50 text-xs font-medium uppercase tracking-wide text-muted-foreground">
                    <tr>
                        <th scope="col" class="px-5 py-3">Student</th>
                        <th scope="col" class="px-5 py-3">Enrollments</th>
                        <th scope="col" class="px-5 py-3">Account</th>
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
                            <td class="px-5 py-4">
                                @if ($student->user_id)
                                    <span class="text-xs text-muted-foreground">Login enabled</span>
                                @else
                                    <span class="text-xs text-muted-foreground">No login account</span>
                                @endif
                            </td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('students.deactivate', $student) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex h-8 items-center rounded-md border border-input bg-background px-2.5 text-xs font-medium shadow-sm transition-colors hover:bg-accent focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring">Deactivate</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center">
                                <p class="font-medium">No active students</p>
                                <p class="mt-1 text-sm text-muted-foreground">Registered learners appear here. Deactivated students can be restored from Archive.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($students->hasPages())
            <div class="border-t border-border px-5 py-4">{{ $students->links() }}</div>
        @endif
    </section>
@endsection
