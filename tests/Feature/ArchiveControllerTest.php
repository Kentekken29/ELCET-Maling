<?php

namespace Tests\Feature;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArchiveControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_archive_page_lists_all_four_archived_record_types(): void
    {
        $instructor = Instructor::create(['name' => 'Alex Rivera']);
        $course = Course::create([
            'code' => 'ARCHIVE-101',
            'title' => 'Archived Course',
            'instructor_id' => $instructor->id,
            'fee' => 100,
            'is_archived' => true,
        ]);
        $student = Student::create([
            'name' => 'Inactive Student',
            'email' => 'inactive@example.com',
            'is_active' => false,
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'enrollment_date' => '2026-01-15',
            'discount_applied' => 0,
            'completion_percentage' => 100,
            'status' => 'archived',
        ]);
        $certificate = Certificate::create([
            'enrollment_id' => $enrollment->id,
            'issued_at' => '2026-01-16 09:00:00',
            'is_archived' => true,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('archive.index'))
            ->assertOk()
            ->assertSee('Certificates')
            ->assertSee('Courses')
            ->assertSee('Enrollments')
            ->assertSee('Students')
            ->assertSee('CERT-'.str_pad((string) $certificate->id, 6, '0', STR_PAD_LEFT))
            ->assertSee('Archived Course')
            ->assertSee('Inactive Student')
            ->assertSee('Unarchive')
            ->assertSee('Reactivate');
    }

    public function test_each_empty_archive_tab_shows_the_empty_state(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('archive.index'));

        $response->assertOk()
            ->assertSee('No archived records found.');

        $this->assertSame(4, substr_count($response->getContent(), 'No archived records found.'));
    }

    public function test_guest_is_redirected_from_archive_to_login(): void
    {
        $this->get(route('archive.index'))
            ->assertRedirect(route('login'));
    }
}
