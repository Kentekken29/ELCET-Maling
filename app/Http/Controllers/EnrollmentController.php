<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnrollmentRequest;
use App\Http\Requests\UpdateEnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Student;
use App\Services\DomainService;
use Illuminate\Http\RedirectResponse;

class EnrollmentController extends Controller
{
    public function __construct(protected DomainService $service) {}

    public function index()
    {
        $enrollments = Enrollment::query()
            ->where('status', 'active')
            ->select([
                'id',
                'student_id',
                'course_id',
                'enrollment_date',
                'discount_applied',
                'completion_percentage',
            ])
            ->with([
                'student:id,name,email',
                'course:id,code,title,fee,instructor_id',
                'course.instructor:id,name',
                'certificate:id,enrollment_id',
            ])
            ->latest('enrollment_date')
            ->latest('id')
            ->paginate(15);

        return view('enrollments.index', compact('enrollments'));
    }

    public function create()
    {
        return view('enrollments.create', [
            'students' => Student::query()
                ->where('is_active', true)
                ->select(['id', 'name'])
                ->orderBy('name')
                ->orderBy('id')
                ->get(),
            'courses' => Course::query()
                ->where('is_archived', false)
                ->select(['id', 'code', 'title'])
                ->orderBy('title')
                ->orderBy('id')
                ->get(),
        ]);
    }

    public function store(StoreEnrollmentRequest $request)
    {
        $this->service->createEnrollment($request->validated());

        return redirect()->route('enrollments.index')->with('success', 'Enrollment created successfully.');
    }

    public function update(UpdateEnrollmentRequest $request, Enrollment $enrollment)
    {
        $this->service->updateEnrollment($enrollment, $request->validated());

        return redirect()->route('enrollments.index')->with('success', 'Enrollment updated successfully.');
    }

    public function archive(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->update(['status' => 'archived']);

        return back()->with('success', 'Enrollment archived. Its student, course, and certificate links remain unchanged.');
    }

    public function restore(Enrollment $enrollment): RedirectResponse
    {
        $enrollment->update(['status' => 'active']);

        return back()->with('success', 'Enrollment restored.');
    }
}
