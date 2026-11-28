<?php

namespace Tests\Feature;

use App\Models\ClassMeeting;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\SiakadDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class AttendanceBarcodeManualTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiakadDatabaseSeeder::class);
    }

    /**
     * Test halaman kehadiran dapat dirender dengan data kelas dan pertemuan lengkap.
     */
    public function test_kehadiran_page_renders_with_classes_and_meetings(): void
    {
        $dosen = User::where('role', User::ROLE_DOSEN)->firstOrFail();

        $response = $this->actingAs($dosen)->get(route('siakad.kehadiran'));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->component('Student/Kehadiran')
            ->has('classes.0.meetings')
        );
    }

    /**
     * Test dosen dapat membuka dan menutup sesi presensi Barcode / QR Code.
     */
    public function test_lecturer_can_open_and_close_qr_session(): void
    {
        $dosen = User::where('role', User::ROLE_DOSEN)->firstOrFail();
        $meeting = ClassMeeting::firstOrFail();

        $now = Carbon::now('Asia/Jakarta');
        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $meeting->courseClass->update([
            'schedule_day' => $dayNames[$now->dayOfWeek],
            'schedule_time' => $now->copy()->subMinutes(5)->format('H:i').' - '.$now->copy()->addMinutes(55)->format('H:i'),
        ]);

        // 1. Dosen membuka sesi QR
        $openResponse = $this->actingAs($dosen)->post(route('siakad.attendance.open-qr', $meeting->id));
        $openResponse->assertRedirect();
        $openResponse->assertSessionHas('success');

        $meeting->refresh();
        $this->assertTrue($meeting->is_qr_active);
        $this->assertNotEmpty($meeting->qr_code_token);
        $this->assertEquals('qr', $meeting->method);

        // 2. Dosen menutup sesi QR
        $closeResponse = $this->actingAs($dosen)->post(route('siakad.attendance.close-qr', $meeting->id));
        $closeResponse->assertRedirect();
        $closeResponse->assertSessionHas('success');

        $meeting->refresh();
        $this->assertFalse($meeting->is_qr_active);
    }

    /**
     * Test dosen dapat menyimpan presensi manual mahasiswa via dropdown (hadir, sakit, izin, alpa).
     */
    public function test_lecturer_can_save_manual_dropdown_attendance(): void
    {
        $dosen = User::where('role', User::ROLE_DOSEN)->firstOrFail();
        $meeting = ClassMeeting::firstOrFail();

        $now = Carbon::now('Asia/Jakarta');
        $dayNames = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        $meeting->courseClass->update([
            'schedule_day' => $dayNames[$now->dayOfWeek],
            'schedule_time' => $now->copy()->subMinutes(5)->format('H:i').' - '.$now->copy()->addMinutes(55)->format('H:i'),
        ]);
        $students = Student::take(3)->get();

        $payload = [
            'attendances' => [
                ['student_id' => $students[0]->id, 'status' => 'hadir', 'notes' => 'Hadir tepat waktu'],
                ['student_id' => $students[1]->id, 'status' => 'sakit', 'notes' => 'Surat dokter RS UKRI'],
                ['student_id' => $students[2]->id, 'status' => 'izin', 'notes' => 'Dispensasi lomba'],
            ],
        ];

        $response = $this->actingAs($dosen)->post(route('siakad.attendance.save-manual', $meeting->id), $payload);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('class_attendances', [
            'class_meeting_id' => $meeting->id,
            'student_id' => $students[0]->id,
            'status' => 'hadir',
            'method' => 'manual_dropdown',
        ]);

        $this->assertDatabaseHas('class_attendances', [
            'class_meeting_id' => $meeting->id,
            'student_id' => $students[1]->id,
            'status' => 'sakit',
            'method' => 'manual_dropdown',
        ]);

        $this->assertDatabaseHas('class_attendances', [
            'class_meeting_id' => $meeting->id,
            'student_id' => $students[2]->id,
            'status' => 'izin',
            'method' => 'manual_dropdown',
        ]);
    }

    /**
     * Test mahasiswa dapat melakukan presensi mandiri dengan memasukkan token Barcode/QR Dosen.
     */
    public function test_student_can_submit_attendance_via_qr_token(): void
    {
        $mahasiswa = User::where('role', User::ROLE_MAHASISWA)->firstOrFail();
        $meeting = ClassMeeting::firstOrFail();

        // Dosen buka sesi QR
        $meeting->update([
            'is_qr_active' => true,
            'qr_code_token' => 'QR-ATT-TEST-TOKEN-1234',
            'qr_expires_at' => now()->addMinutes(30),
        ]);

        $response = $this->actingAs($mahasiswa)->post(route('siakad.attendance.submit-token'), [
            'token' => 'QR-ATT-TEST-TOKEN-1234',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('class_attendances', [
            'class_meeting_id' => $meeting->id,
            'status' => 'hadir',
            'method' => 'qr_scan',
        ]);
    }
}
