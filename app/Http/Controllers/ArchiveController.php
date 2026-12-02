<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Contracts\View\View;

class ArchiveController extends Controller
{
    public function index(): View
    {
        return view('archive.index', [
            'certificates' => Certificate::query()
                ->where('is_archived', true)
                ->select(['id', 'enrollment_id', 'issued_at'])
                ->with([
                    'enrollment:id,student_id,course_id',
                    'enrollment.student:id,name',
                    'enrollment.course:id,title',
                ])
                ->latest('issued_at')
                ->paginate(15, ['*'], 'certificates_page')
                ->withQueryString(),
            'courses' => Course::query()
                ->where('is_archived', true)
                ->select(['id', 'title', 'code'])
                ->withCount('enrollments')
                ->orderBy('title')
                ->paginate(15, ['*'], 'courses_page')
                ->withQueryString(),
            'enrollments' => Enrollment::query()
                ->where('status', 'archived')
                ->select(['id', 'student_id', 'course_id', 'enrollment_date', 'status'])
                ->with(['student:id,name,email', 'course:id,title,code'])
                ->latest('enrollment_date')
                ->paginate(15, ['*'], 'enrollments_page')
                ->withQueryString(),
            'students' => Student::query()
                ->where('is_active', false)
                ->select(['id', 'name', 'email'])
                ->withCount('enrollments')
                ->orderBy('name')
                ->paginate(15, ['*'], 'students_page')
                ->withQueryString(),
        ]);
    }
}
