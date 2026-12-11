<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function index(): View
    {
        $students = Student::query()
            ->select(['id', 'name', 'email', 'user_id'])
            ->where('is_active', true)
            ->withCount('enrollments')
            ->orderBy('name')
            ->orderBy('id')
            ->paginate(15);

        return view('students.index', compact('students'));
    }

    public function deactivate(Request $request, Student $student): RedirectResponse
    {
        abort_if($student->user_id === $request->user()->id, 403, 'You cannot deactivate your own account.');

        DB::transaction(function () use ($student): void {
            $student->update(['is_active' => false]);
            $student->user?->update(['is_active' => false]);
        });

        return back()->with('success', 'Student deactivated. Their account and enrollment history are retained.');
    }

    public function reactivate(Student $student): RedirectResponse
    {
        DB::transaction(function () use ($student): void {
            $student->update(['is_active' => true]);
            $student->user?->update(['is_active' => true]);
        });

        return back()->with('success', 'Student reactivated.');
    }
}
