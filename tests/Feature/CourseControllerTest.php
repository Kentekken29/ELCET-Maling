<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_archived_courses_are_hidden_and_restored_without_changing_enrollments(): void
    {
        $instructor = Instructor::create(['name' => 'Alex Rivera']);
        $activeCourse = Course::create([
            'code' => 'ACTIVE-101',
            'title' => 'Active Course',
            'instructor_id' => $instructor->id,
            'fee' => 100,
        ]);
        $archivedCourse = Course::create([
            'code' => 'ARCHIVE-101',
            'title' => 'Archived Course',
            'instructor_id' => $instructor->id,
            'fee' => 120,
            'is_archived' => true,
        ]);
        $student = Student::create([
            'name' => 'Jordan Smith',
            'email' => 'jordan@example.com',
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $activeCourse->id,
            'enrollment_date' => '2026-01-15',
            'discount_applied' => 0,
            'completion_percentage' => 25,
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('courses.index'))
            ->assertOk()
            ->assertSee('Active Course')
            ->assertDontSee('Archived Course');

        $this->from(route('courses.index'))
            ->patch(route('courses.archive', $activeCourse))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $activeCourse->id,
            'is_archived' => true,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $student->id,
            'course_id' => $activeCourse->id,
        ]);

        $this->patch(route('courses.restore', $archivedCourse))
            ->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $archivedCourse->id,
            'is_archived' => false,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'course_id' => $activeCourse->id,
        ]);
    }
}
