<?php

namespace Tests\Feature;

use Database\Seeders\SiakadDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiakadApiGatewayTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiakadDatabaseSeeder::class);
    }

    public function test_health_check_returns_ok(): void
    {
        $response = $this->getJson('/api/v1/health');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'ok',
                'service' => 'SIAKAD UKRI REST API Gateway',
            ]);
    }

    public function test_classes_endpoint_requires_api_key(): void
    {
        $response = $this->getJson('/api/v1/classes');

        $response->assertStatus(401)
            ->assertJson([
                'status' => 'error',
                'code' => 401,
            ]);
    }

    public function test_classes_endpoint_returns_data_with_valid_key(): void
    {
        $response = $this->withHeaders([
            'X-API-KEY' => 'siakad_ukri_secret_token_2026',
        ])->getJson('/api/v1/classes');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'meta' => ['academic_year', 'semester', 'total_classes'],
                'data' => [
                    '*' => [
                        'siakad_class_id',
                        'course_code',
                        'course_name',
                        'class_code',
                        'credits',
                        'lecturer' => ['name', 'email', 'nip'],
                        'schedule' => ['day', 'time', 'room'],
                        'enrolled_active_students',
                    ],
                ],
            ]);
    }

    public function test_class_roster_endpoint_returns_students_with_perwalian_approval(): void
    {
        $response = $this->withHeaders([
            'X-API-KEY' => 'siakad_ukri_secret_token_2026',
        ])->getJson('/api/v1/classes/SKD-20252-IF301A/roster');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'class_info' => [
                    'siakad_class_id' => 'SKD-20252-IF301A',
                    'course_code' => 'IF-301',
                ],
            ])
            ->assertJsonStructure([
                'roster' => [
                    '*' => [
                        'siakad_krs_id',
                        'npm',
                        'name',
                        'status',
                        'krs_approval' => [
                            'status',
                            'advisor_name',
                            'advisor_nip',
                        ],
                    ],
                ],
            ]);
    }

    public function test_student_krs_endpoint_returns_approved_courses(): void
    {
        $response = $this->withHeaders([
            'X-API-KEY' => 'siakad_ukri_secret_token_2026',
        ])->getJson('/api/v1/students/2210631170001/krs');

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'student' => [
                    'npm' => '2210631170001',
                    'name' => 'Aditya Pratama',
                ],
            ]);
    }

    public function test_sync_grades_from_lms(): void
    {
        $response = $this->withHeaders([
            'X-API-KEY' => 'siakad_ukri_secret_token_2026',
        ])->postJson('/api/v1/grades/sync', [
            'siakad_class_id' => 'SKD-20252-IF301A',
            'academic_year' => '2025/2026',
            'semester' => 'Genap',
            'grades' => [
                [
                    'npm' => '2210631170001',
                    'final_score' => 92.5,
                    'letter_grade' => 'A',
                ],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'meta' => [
                    'total_updated' => 1,
                ],
            ]);

        $this->assertDatabaseHas('study_plan_items', [
            'siakad_krs_id' => 'KRS-SKD-20252-IF301A-2210631170001',
            'final_score' => 92.5,
            'grade_letter' => 'A',
        ]);
    }

    /**
     * Test sinkronisasi data mahasiswa dua arah (SIAKAD <-> LMS) via REST API Gateway.
     */
    public function test_api_gateway_can_list_and_sync_students_bidirectionally(): void
    {
        $listResponse = $this->withHeaders([
            'X-API-KEY' => 'siakad_ukri_secret_token_2026',
        ])->getJson('/api/v1/students');

        $listResponse->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonFragment([
                'npm' => '2210631170001',
            ]);

        $syncResponse = $this->withHeaders([
            'X-API-KEY' => 'siakad_ukri_secret_token_2026',
        ])->postJson('/api/v1/students/sync', [
            'students' => [
                [
                    'npm' => '2210631179999',
                    'name' => 'Mahasiswa Sinkron LMS',
                    'email' => 'sync.lms@mhs.ukri.ac.id',
                    'department' => 'Teknik Informatika',
                    'entry_year' => 2024,
                    'semester' => 2,
                ],
            ],
        ]);

        $syncResponse->assertStatus(200)
            ->assertJson([
                'status' => 'success',
                'synced_count' => 1,
            ]);

        $this->assertDatabaseHas('students', [
            'npm' => '2210631179999',
            'name' => 'Mahasiswa Sinkron LMS',
        ]);

        $this->assertDatabaseHas('users', [
            'username' => '2210631179999',
            'role' => 'mahasiswa',
        ]);
    }
}
