<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Instructor;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_with_the_same_name_are_listed_by_id(): void
    {
        $this->actingAs(User::factory()->create());

        $firstStudent = Student::create([
            'name' => 'Alex Kim',
            'email' => 'alex.first@example.com',
        ]);
        $secondStudent = Student::create([
            'name' => 'Alex Kim',
            'email' => 'alex.second@example.com',
        ]);

        $this->get(route('students.index'))
            ->assertOk()
            ->assertViewHas('students', fn ($students): bool => $students->getCollection()->pluck('id')->all() === [
                $firstStudent->id,
                $secondStudent->id,
            ]);
    }

    public function test_deactivating_and_reactivating_a_student_preserves_account_and_enrollments(): void
    {
        $user = User::factory()->create([
            'name' => 'Jordan Smith',
            'email' => 'jordan@example.com',
        ]);
        $student = Student::create([
            'name' => $user->name,
            'email' => $user->email,
            'user_id' => $user->id,
        ]);
        $instructor = Instructor::create(['name' => 'Alex Rivera']);
        $course = Course::create([
            'code' => 'FOUND-101',
            'title' => 'Foundations of Learning',
            'instructor_id' => $instructor->id,
            'fee' => 100,
        ]);
        $enrollment = Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'enrollment_date' => '2026-01-15',
            'discount_applied' => 0,
            'completion_percentage' => 25,
        ]);
        $administrator = User::factory()->create();

        $this->actingAs($administrator)
            ->get(route('students.index'))
            ->assertOk()
            ->assertSee('Jordan Smith');

        $this->from(route('students.index'))
            ->patch(route('students.deactivate', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'user_id' => $user->id,
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => false,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $student->id,
            'course_id' => $course->id,
        ]);
        $this->get(route('students.index'))
            ->assertOk()
            ->assertDontSee('Jordan Smith');
        $this->get(route('archive.index'))
            ->assertOk()
            ->assertSee('Jordan Smith');

        $this->patch(route('students.reactivate', $student))
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_student_cannot_deactivate_their_own_account(): void
    {
        $user = User::factory()->create([
            'name' => 'Jordan Smith',
            'email' => 'jordan@example.com',
        ]);
        $student = Student::create([
            'name' => $user->name,
            'email' => $user->email,
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->patch(route('students.deactivate', $student))
            ->assertForbidden();

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'is_active' => true,
        ]);
    }

    public function test_guest_is_redirected_from_the_students_list_to_login(): void
    {
        $this->get(route('students.index'))
            ->assertRedirect(route('login'));
    }
}
