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

class CertificateControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_certificates(): void
    {
        $this->get(route('certificates.index'))
            ->assertRedirect(route('login'));
    }

    public function test_certificate_index_shows_issued_certificates(): void
    {
        $enrollment = $this->createEnrollment();
        $certificate = Certificate::create([
            'enrollment_id' => $enrollment->id,
            'issued_at' => now(),
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('certificates.index'));

        $response->assertOk()
            ->assertSee('CERT-'.str_pad((string) $certificate->id, 6, '0', STR_PAD_LEFT))
            ->assertSee('Foundations of Learning')
            ->assertSee('Jordan Smith')
            ->assertSee('Select all certificates matching the current filters')
            ->assertSee('data-certificate-row-selection', false)
            ->assertSee('Preview')
            ->assertSee('images/certificate-preview.svg')
            ->assertSee('width="50" height="35"', false)
            ->assertSee('rounded-md object-cover shadow-sm', false)
            ->assertSee('Download Selected')
            ->assertSee('Archive Selected')
            ->assertSee('Archive');
    }

    public function test_certificate_search_filters_by_student_name_or_certificate_id(): void
    {
        $jordanEnrollment = $this->createEnrollment();
        $jordanCertificate = Certificate::create([
            'enrollment_id' => $jordanEnrollment->id,
            'issued_at' => '2026-01-15 09:00:00',
        ]);
        $mariaEnrollment = $this->createEnrollment(
            studentName: 'Maria Santos',
            courseTitle: 'Web Design',
            courseCode: 'WEB-101',
        );
        $mariaCertificate = Certificate::create([
            'enrollment_id' => $mariaEnrollment->id,
            'issued_at' => '2026-02-20 09:00:00',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('certificates.index', ['search' => 'Maria']))
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertDontSee('Jordan Smith');

        $this->get(route('certificates.index', ['search' => 'CERT-'.str_pad((string) $mariaCertificate->id, 6, '0', STR_PAD_LEFT)]))
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertDontSee('Jordan Smith');

        $this->get(route('certificates.index', ['search' => 'CERT-'.str_pad((string) $jordanCertificate->id, 6, '0', STR_PAD_LEFT)]))
            ->assertOk()
            ->assertSee('Jordan Smith')
            ->assertDontSee('Maria Santos');
    }

    public function test_certificate_course_and_issue_date_filters_can_be_combined(): void
    {
        $jordanEnrollment = $this->createEnrollment();
        Certificate::create([
            'enrollment_id' => $jordanEnrollment->id,
            'issued_at' => '2026-01-15 09:00:00',
        ]);
        $mariaEnrollment = $this->createEnrollment(
            studentName: 'Maria Santos',
            courseTitle: 'Web Design',
            courseCode: 'WEB-101',
        );
        $mariaCertificate = Certificate::create([
            'enrollment_id' => $mariaEnrollment->id,
            'issued_at' => '2026-02-20 09:00:00',
        ]);

        $this->actingAs(User::factory()->create())
            ->get(route('certificates.index', [
                'course_id' => $mariaEnrollment->course_id,
                'issue_date' => '2026-02-20',
            ]))
            ->assertOk()
            ->assertSee('Maria Santos')
            ->assertDontSee('Jordan Smith')
            ->assertSee('value="'.$mariaEnrollment->course_id.'" selected', false)
            ->assertSee('value="2026-02-20" selected', false)
            ->assertSee('CERT-'.str_pad((string) $mariaCertificate->id, 6, '0', STR_PAD_LEFT));
    }

    public function test_certificate_filters_reject_invalid_values(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('certificates.index', [
                'course_id' => 'not-a-course',
                'issue_date' => 'not-a-date',
            ]))
            ->assertSessionHasErrors(['course_id', 'issue_date']);
    }

    public function test_certificate_view_escapes_student_name_and_can_be_printed(): void
    {
        $enrollment = $this->createEnrollment(studentName: '<script>alert(1)</script>');
        $certificate = Certificate::create([
            'enrollment_id' => $enrollment->id,
            'issued_at' => now(),
        ]);

        $response = $this->actingAs(User::factory()->create())
            ->get(route('certificates.show', $certificate));

        $response->assertOk()
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('Print certificate')
            ->assertDontSee('<script>alert(1)</script>', false);
    }

    public function test_archiving_hides_a_certificate_and_restoring_makes_it_available_again(): void
    {
        $enrollment = $this->createEnrollment();
        $certificate = Certificate::create([
            'enrollment_id' => $enrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('certificates.index'))
            ->patch(route('certificates.archive', $certificate))
            ->assertRedirect(route('certificates.index'))
            ->assertSessionHas('clear_certificate_selection', true);

        $this->assertDatabaseHas('certificates', [
            'id' => $certificate->id,
            'enrollment_id' => $enrollment->id,
            'is_archived' => true,
        ]);
        $this->get(route('certificates.index'))
            ->assertOk()
            ->assertDontSee('CERT-'.str_pad((string) $certificate->id, 6, '0', STR_PAD_LEFT));
        $this->get(route('certificates.show', $certificate))
            ->assertNotFound();

        $this->from(route('archive.index'))
            ->patch(route('certificates.restore', $certificate))
            ->assertRedirect(route('archive.index'));

        $this->assertDatabaseHas('certificates', [
            'id' => $certificate->id,
            'enrollment_id' => $enrollment->id,
            'is_archived' => false,
        ]);
        $this->get(route('certificates.index'))
            ->assertOk()
            ->assertSee('CERT-'.str_pad((string) $certificate->id, 6, '0', STR_PAD_LEFT));
    }

    public function test_selected_certificates_open_in_a_combined_print_ready_page(): void
    {
        $selectedEnrollment = $this->createEnrollment(studentName: 'Jordan Lee');
        $selectedCertificate = Certificate::create([
            'enrollment_id' => $selectedEnrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);
        $otherEnrollment = $this->createEnrollment(
            studentName: 'Maria Santos',
            courseTitle: 'Web Design',
            courseCode: 'WEB-101',
        );
        Certificate::create([
            'enrollment_id' => $otherEnrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('certificates.bulk-print'), [
                'ids' => [$selectedCertificate->id],
            ])
            ->assertOk()
            ->assertViewIs('certificates.print-selected')
            ->assertViewHas('certificateCount', 1)
            ->assertSee('Jordan Lee')
            ->assertDontSee('Maria Santos')
            ->assertSee('Print certificates');
    }

    public function test_all_filtered_certificates_can_be_printed_except_excluded_rows(): void
    {
        $excludedEnrollment = $this->createEnrollment(studentName: 'Jordan Lee');
        $excludedCertificate = Certificate::create([
            'enrollment_id' => $excludedEnrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);
        $includedEnrollment = $this->createEnrollment(studentName: 'Jordan Kim');
        Certificate::create([
            'enrollment_id' => $includedEnrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);
        $otherEnrollment = $this->createEnrollment(
            studentName: 'Maria Santos',
            courseTitle: 'Web Design',
            courseCode: 'WEB-101',
        );
        Certificate::create([
            'enrollment_id' => $otherEnrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);

        $this->actingAs(User::factory()->create())
            ->post(route('certificates.bulk-print'), [
                'all_filtered' => 1,
                'search' => 'Jordan',
                'issue_date' => '2026-03-10',
                'excluded_ids' => [$excludedCertificate->id],
            ])
            ->assertOk()
            ->assertViewHas('certificateCount', 1)
            ->assertSee('Jordan Kim')
            ->assertDontSee('Jordan Lee')
            ->assertDontSee('Maria Santos');
    }

    public function test_selected_certificates_are_archived_without_changing_their_enrollment_relationship(): void
    {
        $selectedEnrollment = $this->createEnrollment();
        $selectedCertificate = Certificate::create([
            'enrollment_id' => $selectedEnrollment->id,
            'issued_at' => now(),
        ]);
        $otherEnrollment = $this->createEnrollment(
            studentName: 'Maria Santos',
            courseTitle: 'Web Design',
            courseCode: 'WEB-101',
        );
        $otherCertificate = Certificate::create([
            'enrollment_id' => $otherEnrollment->id,
            'issued_at' => now(),
        ]);
        $user = User::factory()->create();

        $this->actingAs($user)
            ->from(route('certificates.index'))
            ->patch(route('certificates.bulk-revoke'), [
                'ids' => [$selectedCertificate->id],
            ])
            ->assertRedirect(route('certificates.index'))
            ->assertSessionHas('success', '1 certificate archived.')
            ->assertSessionHas('clear_certificate_selection', true);

        $this->assertDatabaseHas('certificates', [
            'id' => $selectedCertificate->id,
            'enrollment_id' => $selectedEnrollment->id,
            'is_archived' => true,
        ]);
        $this->assertDatabaseHas('certificates', ['id' => $otherCertificate->id]);

        $this->patch(route('certificates.restore', $selectedCertificate))
            ->assertRedirect(route('certificates.index'));

        $this->assertDatabaseHas('certificates', [
            'id' => $selectedCertificate->id,
            'enrollment_id' => $selectedEnrollment->id,
            'is_archived' => false,
        ]);
    }

    public function test_all_filtered_certificates_can_be_archived_except_excluded_rows(): void
    {
        $excludedEnrollment = $this->createEnrollment(studentName: 'Jordan Lee');
        $excludedCertificate = Certificate::create([
            'enrollment_id' => $excludedEnrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);
        $deletedEnrollment = $this->createEnrollment(studentName: 'Jordan Kim');
        $deletedCertificate = Certificate::create([
            'enrollment_id' => $deletedEnrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);
        $otherEnrollment = $this->createEnrollment(
            studentName: 'Maria Santos',
            courseTitle: 'Web Design',
            courseCode: 'WEB-101',
        );
        $otherCertificate = Certificate::create([
            'enrollment_id' => $otherEnrollment->id,
            'issued_at' => '2026-03-10 09:00:00',
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('certificates.index'))
            ->patch(route('certificates.bulk-revoke'), [
                'all_filtered' => 1,
                'search' => 'Jordan',
                'issue_date' => '2026-03-10',
                'excluded_ids' => [$excludedCertificate->id],
            ])
            ->assertRedirect(route('certificates.index', [
                'search' => 'Jordan',
                'issue_date' => '2026-03-10',
            ]))
            ->assertSessionHas('success', '1 certificate archived.');

        $this->assertDatabaseHas('certificates', ['id' => $excludedCertificate->id, 'is_archived' => false]);
        $this->assertDatabaseHas('certificates', ['id' => $deletedCertificate->id, 'is_archived' => true]);
        $this->assertDatabaseHas('certificates', ['id' => $otherCertificate->id, 'is_archived' => false]);
    }

    public function test_bulk_certificate_actions_require_authentication_and_a_selection(): void
    {
        $this->post(route('certificates.bulk-print'))
            ->assertRedirect(route('login'));
        $this->patch(route('certificates.bulk-revoke'))
            ->assertRedirect(route('login'));

        $this->actingAs(User::factory()->create())
            ->from(route('certificates.index'))
            ->post(route('certificates.bulk-print'), ['ids' => []])
            ->assertRedirect(route('certificates.index'))
            ->assertSessionHasErrors('ids');
    }

    public function test_bulk_revocation_rejects_certificate_ids_that_do_not_exist(): void
    {
        $enrollment = $this->createEnrollment();
        $certificate = Certificate::create([
            'enrollment_id' => $enrollment->id,
            'issued_at' => now(),
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('certificates.index'))
            ->patch(route('certificates.bulk-revoke'), [
                'ids' => [999999],
            ])
            ->assertRedirect(route('certificates.index'))
            ->assertSessionHasErrors('ids.0');

        $this->assertDatabaseHas('certificates', ['id' => $certificate->id]);
    }

    public function test_completed_enrollment_can_receive_a_certificate(): void
    {
        $enrollment = $this->createEnrollment();

        $response = $this->actingAs(User::factory()->create())
            ->post(route('certificates.store', $enrollment));

        $response->assertRedirect(route('certificates.show', Certificate::query()->first()));
        $this->assertDatabaseHas('certificates', [
            'enrollment_id' => $enrollment->id,
        ]);
    }

    public function test_incomplete_enrollment_cannot_receive_a_certificate(): void
    {
        $enrollment = $this->createEnrollment(completionPercentage: 99);

        $response = $this->actingAs(User::factory()->create())
            ->from(route('enrollments.index'))
            ->post(route('certificates.store', $enrollment));

        $response->assertRedirect(route('enrollments.index'))
            ->assertSessionHasErrors([
                'certificate' => 'Certificate cannot be issued until completion reaches 100%.',
            ]);
        $this->assertDatabaseMissing('certificates', [
            'enrollment_id' => $enrollment->id,
        ]);
    }

    public function test_archived_certificate_cannot_be_issued_again_without_restoring_it(): void
    {
        $enrollment = $this->createEnrollment();
        $certificate = Certificate::create([
            'enrollment_id' => $enrollment->id,
            'issued_at' => now(),
            'is_archived' => true,
        ]);

        $this->actingAs(User::factory()->create())
            ->from(route('enrollments.index'))
            ->post(route('certificates.store', $enrollment))
            ->assertRedirect(route('enrollments.index'))
            ->assertSessionHasErrors([
                'certificate' => 'This certificate is archived. Restore it before issuing another certificate.',
            ]);

        $this->assertDatabaseHas('certificates', [
            'id' => $certificate->id,
            'enrollment_id' => $enrollment->id,
            'is_archived' => true,
        ]);
    }

    private function createEnrollment(
        int $completionPercentage = 100,
        string $studentName = 'Jordan Smith',
        string $courseTitle = 'Foundations of Learning',
        string $courseCode = 'FOUND-101',
    ): Enrollment {
        $instructor = Instructor::create(['name' => 'Alex Rivera']);
        $student = Student::create([
            'name' => $studentName,
            'email' => strtolower(str_replace(' ', '.', $studentName)).'@example.com',
        ]);
        $course = Course::create([
            'code' => $courseCode,
            'title' => $courseTitle,
            'instructor_id' => $instructor->id,
            'fee' => 100,
        ]);

        return Enrollment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'enrollment_date' => '2026-01-15',
            'discount_applied' => 0,
            'completion_percentage' => $completionPercentage,
        ]);
    }
}
