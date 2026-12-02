<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\DomainService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function __construct(protected DomainService $service) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'issue_date' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $search = trim($filters['search'] ?? '');
        $courseId = $filters['course_id'] ?? null;
        $issueDate = $filters['issue_date'] ?? null;

        $certificates = $this->filteredCertificates($filters)
            ->with(['enrollment.student', 'enrollment.course.instructor'])
            ->latest('issued_at')
            ->paginate(15)
            ->withQueryString();

        $courses = Course::query()
            ->whereHas('enrollments.certificate', fn ($query) => $query->where('is_archived', false))
            ->orderBy('title')
            ->get(['id', 'title']);
        $issueDates = Certificate::query()
            ->where('is_archived', false)
            ->selectRaw('DATE(issued_at) as issue_date')
            ->distinct()
            ->orderByDesc('issue_date')
            ->pluck('issue_date');

        return view('certificates.index', compact('certificates', 'courses', 'issueDates', 'search', 'courseId', 'issueDate'));
    }

    public function printSelected(Request $request): View
    {
        $certificates = $this->selectedCertificates($request);

        if (! $certificates->exists()) {
            throw ValidationException::withMessages([
                'selection' => 'No certificates match your selection.',
            ]);
        }

        $certificateCount = (clone $certificates)->count();

        return view('certificates.print-selected', [
            'certificates' => $certificates
                ->with(['enrollment.student', 'enrollment.course.instructor'])
                ->lazy(100),
            'certificateCount' => $certificateCount,
        ]);
    }

    public function revokeSelected(Request $request): RedirectResponse
    {
        $filters = $this->validateSelection($request);
        $archivedCount = $this->selectedCertificates($request, $filters)
            ->where('is_archived', false)
            ->update(['is_archived' => true]);

        if ($archivedCount === 0) {
            throw ValidationException::withMessages([
                'selection' => 'No certificates match your selection.',
            ]);
        }

        return redirect()
            ->route('certificates.index', array_filter([
                'search' => $filters['search'] ?? null,
                'course_id' => $filters['course_id'] ?? null,
                'issue_date' => $filters['issue_date'] ?? null,
            ], fn ($value) => $value !== null && $value !== ''))
            ->with('success', $archivedCount.' '.Str::plural('certificate', $archivedCount).' archived.')
            ->with('clear_certificate_selection', true);
    }

    public function archive(Certificate $certificate): RedirectResponse
    {
        $certificate->update(['is_archived' => true]);

        return back()
            ->with('success', 'Certificate archived. You can restore it from Archive.')
            ->with('clear_certificate_selection', true);
    }

    public function restore(Certificate $certificate): RedirectResponse
    {
        $certificate->update(['is_archived' => false]);

        return back()->with('success', 'Certificate restored.');
    }

    public function show(Certificate $certificate): View
    {
        abort_if($certificate->is_archived, 404);

        $certificate->load(['enrollment.student', 'enrollment.course.instructor']);

        return view('certificates.show', compact('certificate'));
    }

    public function store(Enrollment $enrollment): RedirectResponse
    {
        try {
            $certificate = $this->service->issueCertificate($enrollment->id);
        } catch (\DomainException $exception) {
            return back()->withErrors(['certificate' => $exception->getMessage()]);
        }

        return redirect()
            ->route('certificates.show', $certificate)
            ->with('success', 'Certificate issued successfully.');
    }

    private function filteredCertificates(array $filters): Builder
    {
        $search = trim($filters['search'] ?? '');
        $certificateId = preg_replace('/^CERT-/i', '', $search);
        $certificateId = is_string($certificateId) && ctype_digit($certificateId)
            ? (int) $certificateId
            : null;

        return Certificate::query()
            ->where('is_archived', false)
            ->when($search !== '', function ($query) use ($search, $certificateId): void {
                $query->where(function ($query) use ($search, $certificateId): void {
                    $query->whereHas('enrollment.student', function ($query) use ($search): void {
                        $query->whereLike('name', '%'.$search.'%');
                    });

                    if ($certificateId !== null) {
                        $query->orWhere('id', $certificateId);
                    }
                });
            })
            ->when($filters['course_id'] ?? null, function ($query, $courseId): void {
                $query->whereHas('enrollment', function ($query) use ($courseId): void {
                    $query->where('course_id', $courseId);
                });
            })
            ->when($filters['issue_date'] ?? null, fn ($query, $issueDate) => $query->whereDate('issued_at', $issueDate));
    }

    private function selectedCertificates(Request $request, ?array $validated = null): Builder
    {
        $validated ??= $this->validateSelection($request);

        if ($request->boolean('all_filtered')) {
            $query = $this->filteredCertificates($validated);

            if (! empty($validated['excluded_ids'])) {
                $query->whereNotIn('id', $validated['excluded_ids']);
            }

            return $query;
        }

        return Certificate::query()
            ->where('is_archived', false)
            ->whereIn('id', $validated['ids']);
    }

    private function validateSelection(Request $request): array
    {
        return $request->validate([
            'all_filtered' => ['sometimes', 'boolean'],
            'ids' => ['required_unless:all_filtered,1', 'array', 'min:1'],
            'ids.*' => ['required', 'integer', 'distinct', 'exists:certificates,id'],
            'excluded_ids' => ['exclude_unless:all_filtered,1', 'array'],
            'excluded_ids.*' => ['integer', 'distinct', 'exists:certificates,id'],
            'search' => ['nullable', 'string', 'max:100'],
            'course_id' => ['nullable', 'integer', 'exists:courses,id'],
            'issue_date' => ['nullable', 'date_format:Y-m-d'],
        ]);
    }
}
