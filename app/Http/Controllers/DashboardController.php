<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'courses' => Course::where('is_archived', false)->count(),
            'students' => Student::where('is_active', true)->count(),
            'enrollments' => Enrollment::where('status', 'active')->count(),
        ];
        $recentEnrollments = Enrollment::query()
            ->where('status', 'active')
            ->select(['id', 'student_id', 'course_id', 'enrollment_date', 'completion_percentage'])
            ->with([
                'student:id,name',
                'course:id,title',
            ])
            ->latest('enrollment_date')
            ->latest('id')
            ->limit(5)
            ->get();

        return view('dashboard', compact('stats', 'recentEnrollments'));
    }
}
