<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Department;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudyPlan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test portal renders Inertia page with expected academic data.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $faculty = Faculty::create(['code' => 'FTI', 'name' => 'Fakultas Teknik dan Ilmu Komputer']);
        $department = Department::create(['faculty_id' => $faculty->id, 'code' => 'IF', 'name' => 'Informatika']);
        $lecturer = Lecturer::create([
            'nidn' => '0401018801',
            'nip' => '198801012015041001',
            'name' => 'Dr. Ir. Budi Raharjo, M.T.',
            'email' => 'budi@ukri.ac.id',
            'faculty' => 'Fakultas Teknik dan Ilmu Komputer',
            'department' => 'Informatika',
        ]);
        $student = Student::create([
            'npm' => '2210631170000',
            'name' => 'Mahasiswa Utama UKRI',
            'email' => 'mahasiswa@ukri.ac.id',
            'faculty' => 'Fakultas Teknik dan Ilmu Komputer',
            'department' => 'Informatika',
            'advisor_id' => $lecturer->id,
            'academic_status' => 'active',
            'admission_year' => 2022,
        ]);
        $course = Course::create([
            'code' => 'IF-301',
            'name' => 'Pemrograman Berbasis Web',
            'credits' => 3,
            'semester' => 4,
            'faculty' => 'Fakultas Teknik dan Ilmu Komputer',
            'department' => 'Informatika',
        ]);
        CourseClass::create([
            'course_id' => $course->id,
            'lecturer_id' => $lecturer->id,
            'siakad_class_id' => 'SKD-20252-IF301A',
            'class_code' => 'IF-22-A',
            'academic_year' => '2025/2026',
            'semester_type' => 'Genap',
            'schedule_day' => 'Rabu',
            'schedule_time' => '10:30 - 13:00 WIB',
            'room' => 'Ruang 304 Gedung A UKRI',
            'quota' => 40,
        ]);
        StudyPlan::create([
            'student_id' => $student->id,
            'advisor_id' => $lecturer->id,
            'academic_year' => '2025/2026',
            'semester_type' => 'Genap',
            'total_credits' => 3,
            'status' => 'approved',
            'approved_at' => now(),
        ]);

        // Guest otomatis diarahkan langsung ke halaman login
        $this->get('/')->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Portal')
            ->has('studyPlans')
            ->has('classes')
            ->has('stats')
        );
    }

    /**
     * Test toggling perwalian approval status.
     */
    public function test_advisor_can_toggle_study_plan_approval(): void
    {
        $faculty = Faculty::create(['code' => 'FTI', 'name' => 'Fakultas Teknik dan Ilmu Komputer']);
        $department = Department::create(['faculty_id' => $faculty->id, 'code' => 'IF', 'name' => 'Informatika']);
        $lecturer = Lecturer::create([
            'nidn' => '0401018801',
            'nip' => '198801012015041001',
            'name' => 'Dr. Ir. Budi Raharjo, M.T.',
            'email' => 'budi@ukri.ac.id',
            'faculty' => 'Fakultas Teknik dan Ilmu Komputer',
            'department' => 'Informatika',
        ]);
        $student = Student::create([
            'npm' => '2210631170000',
            'name' => 'Mahasiswa Utama UKRI',
            'email' => 'mahasiswa@ukri.ac.id',
            'faculty' => 'Fakultas Teknik dan Ilmu Komputer',
            'department' => 'Informatika',
            'advisor_id' => $lecturer->id,
            'academic_status' => 'active',
            'admission_year' => 2022,
        ]);
        $studyPlan = StudyPlan::create([
            'student_id' => $student->id,
            'advisor_id' => $lecturer->id,
            'academic_year' => '2025/2026',
            'semester_type' => 'Genap',
            'total_credits' => 3,
            'status' => 'draft',
        ]);

        $dosenUser = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $response = $this->actingAs($dosenUser)->post(route('siakad.study-plans.toggle', $studyPlan->id));

        $response->assertRedirect();
        $this->assertEquals('approved', $studyPlan->fresh()->status);
    }
}
