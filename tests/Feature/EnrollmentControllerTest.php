<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EnrollmentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_archiving_hides_enrollment_and_restoring_preserves_its_relations(): void
    {
        [$enrollment, $student, $course] = $this->createEnrollment();

        $this->actingAs(User::factory()->create())
            ->get(route('enrollments.index'))
            ->assertOk()
            ->assertSee('Jordan Smith')
            ->assertSee('Foundations of Learning');

        $this->from(route('enrollments.index'))
            ->patch(route('enrollments.archive', $enrollment))
            ->assertRedirect(route('enrollments.index'));

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'archived',
        ]);
        $this->get(route('enrollments.index'))
            ->assertOk()
            ->assertDontSee('Jordan Smith');
        $this->get(route('archive.index'))
            ->assertOk()
            ->assertSee('Jordan Smith')
            ->assertSee('Foundations of Learning');

        $this->patch(route('enrollments.restore', $enrollment))
            ->assertRedirect(route('enrollments.index'));

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $student->id,
            'course_id' => $course->id,
            'status' => 'active',
        ]);
    }

    public function test_new_enrollment_options_exclude_archived_courses_and_inactive_students(): void
    {
        $instructor = Instructor::create(['name' => 'Alex Rivera']);
        Course::create([
            'code' => 'ACTIVE-101',
            'title' => 'Active Course',
            'instructor_id' => $instructor->id,
            'fee' => 100,
        ]);
        Course::create([
            'code' => 'ARCHIVE-101',
            'title' => 'Archived Course',
            'instructor_id' => $instructor->id,
            'fee' => 100,
            'is_archived' => true,
        ]);
        Student::create([
            'name' => 'Active Student',
            'email' => 'active@example.com',
        ]);
        Student::create([
            'name' => 'Inactive Student',
            'email' => 'inactive@example.com',
            'is_active' => false,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('enrollments.create'))
            ->assertOk()
            ->assertSee('Active Student')
            ->assertDontSee('Inactive Student')
            ->assertSee('Active Course')
            ->assertDontSee('Archived Course');
    }

    public function test_enrollment_submission_rejects_an_inactive_student(): void
    {
        $instructor = Instructor::create(['name' => 'Alex Rivera']);
        $course = Course::create([
            'code' => 'FOUND-101',
            'title' => 'Foundations of Learning',
            'instructor_id' => $instructor->id,
            'fee' => 100,
        ]);
        $student = Student::create([
            'name' => 'Inactive Student',
            'email' => 'inactive@example.com',
            'is_active' => false,
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('enrollments.create'))
            ->post(route('enrollments.store'), [
                'student_name' => $student->name,
                'student_id' => $student->id,
                'course_name' => $course->title,
                'course_id' => $course->id,
                'enrollment_date' => '2026-01-15',
            ])
            ->assertRedirect(route('enrollments.create'))
            ->assertSessionHasErrors([
                'student_name' => 'This student account is inactive. Reactivate it before creating an enrollment.',
            ]);

        $this->assertDatabaseMissing('enrollments', [
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    public function test_enrollment_submission_rejects_an_archived_course(): void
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
            'name' => 'Jordan Smith',
            'email' => 'jordan@example.com',
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('enrollments.create'))
            ->post(route('enrollments.store'), [
                'student_name' => $student->name,
                'student_id' => $student->id,
                'course_name' => $course->title,
                'course_id' => $course->id,
                'enrollment_date' => '2026-01-15',
            ])
            ->assertRedirect(route('enrollments.create'))
            ->assertSessionHasErrors([
                'course_name' => 'This course is archived. Restore it before creating an enrollment.',
            ]);

        $this->assertDatabaseMissing('enrollments', [
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
    }

    /**
     * @return array{Enrollment, Student, Course}
     */
    private function createEnrollment(): array
    {
        $instructor = Instructor::create(['name' => 'Alex Rivera']);
        $course = Course::create([
            'code' => 'FOUND-101',
            'title' => 'Foundations of Learning',
            'instructor_id' => $instructor->id,
            'fee' => 100,
        ]);
        $student = Student::create([
            'name' => 'Jordan Smith',
            'email' => 'jordan@example.com',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'enrollment_date' => '2026-01-15',
            'discount_applied' => 0,
            'completion_percentage' => 25,
        ]);

        return [$enrollment, $student, $course];
    }
}
