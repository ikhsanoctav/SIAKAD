<?php

namespace Tests\Feature;

use App\Models\AcademicPeriod;
use App\Models\AssistantAssignment;
use App\Models\ClassAttendance;
use App\Models\CourseClass;
use App\Models\Dispensation;
use App\Models\LetterRequest;
use App\Models\Student;
use App\Models\StudentBill;
use App\Models\StudentGrade;
use App\Models\User;
use Database\Seeders\SiakadDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SiakadPrdWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(SiakadDatabaseSeeder::class);
    }

    public function test_all_ten_roles_including_wr2_and_wr3_can_access_their_dashboards(): void
    {
        $wr2 = User::where('role', User::ROLE_ADMIN_WR2)->firstOrFail();
        $wr3 = User::where('role', User::ROLE_ADMIN_WR3)->firstOrFail();

        $this->actingAs($wr2)->get(route('siakad.wr2'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Wr2/Dashboard'));

        $this->actingAs($wr3)->get(route('siakad.wr3'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page->component('Wr3/Dashboard'));

        // Mahasiswa dilarang mengakses dashboard WR II / WR III
        $mhs = User::where('role', User::ROLE_MAHASISWA)->firstOrFail();
        $this->actingAs($mhs)->get(route('siakad.wr2'))->assertStatus(403);
        $this->actingAs($mhs)->get(route('siakad.wr3'))->assertStatus(403);
    }

    public function test_multi_role_user_and_assignment_based_asdos_can_switch_active_role(): void
    {
        // Dosen sekaligus memiliki role Akademik
        $dosen = User::where('email', 'dosen@ukri.ac.id')->firstOrFail();
        $this->actingAs($dosen)
            ->post(route('siakad.role.switch'), ['role' => User::ROLE_AKADEMIK])
            ->assertRedirect(route('siakad.portal'));

        $this->actingAs($dosen)
            ->get(route('siakad.dashboard'))
            ->assertInertia(fn (Assert $page) => $page->component('Akademik/Dashboard'));

        // Mahasiswa Utama memiliki penugasan aktif Asisten Dosen tanpa akun baru
        $mhsUtama = User::where('email', 'mahasiswa@ukri.ac.id')->firstOrFail();
        $this->assertTrue(in_array('asisten_dosen', array_column($mhsUtama->available_roles, 'key'), true));

        $this->actingAs($mhsUtama)
            ->post(route('siakad.role.switch'), ['role' => User::ROLE_ASISTEN_DOSEN])
            ->assertRedirect(route('siakad.portal'));

        $this->actingAs($mhsUtama)
            ->get(route('siakad.dashboard'))
            ->assertInertia(fn (Assert $page) => $page->component('Asdos/Dashboard'));
    }

    public function test_dispensation_workflow_mahasiswa_to_wr2_to_keuangan(): void
    {
        $mhsUser = User::where('username', '20241320009')->firstOrFail();
        $wr2 = User::where('role', User::ROLE_ADMIN_WR2)->firstOrFail();
        $keuangan = User::where('role', User::ROLE_KEUANGAN)->firstOrFail();

        $student = Student::firstOrFail();
        $bill = StudentBill::where('student_id', $student->id)->firstOrFail();
        $bill->update(['status' => 'partial', 'paid_amount' => 1500000]);

        // 1. Mahasiswa mengajukan dispensasi
        $this->actingAs($mhsUser)->post(route('siakad.mahasiswa.dispensations.store'), [
            'dispensation_type' => 'Penundaan Bayar UAS',
            'reason' => 'Menunggu pencairan dana keluarga akhir bulan ini.',
            'agreed_deadline' => now()->addDays(20)->toDateString(),
        ])->assertRedirect();

        $dispensation = Dispensation::latest('id')->firstOrFail();
        $this->assertEquals('pending_wr2', $dispensation->status);

        // 2. Admin WR II menyetujui dispensasi & meneruskan ke Keuangan
        $this->actingAs($wr2)->post(route('siakad.wr2.dispensations.decide', $dispensation->id), [
            'decision' => 'approved_wr2',
            'agreed_terms' => 'Pelunasan sisa tunggakan paling lambat 20 hari ke depan.',
            'agreed_deadline' => now()->addDays(20)->toDateString(),
        ])->assertRedirect();

        $dispensation->refresh();
        $this->assertEquals('approved_wr2', $dispensation->status);
        $this->assertNotEmpty($dispensation->wr2_proof_path);

        // 3. Keuangan memvalidasi dispensasi WR II -> tagihan status berubah menjadi dispensation
        $this->actingAs($keuangan)->post(route('siakad.keuangan.dispensations.validate', $dispensation->id))
            ->assertRedirect();

        $dispensation->refresh();
        $bill->refresh();
        $this->assertEquals('validated_keuangan', $dispensation->status);
        $this->assertEquals('dispensation', $bill->status);
    }

    public function test_wr3_student_npm_search_is_logged_in_audit_logs(): void
    {
        $wr3 = User::where('role', User::ROLE_ADMIN_WR3)->firstOrFail();

        $response = $this->actingAs($wr3)->getJson(route('siakad.wr3.students.search', ['npm' => '2210631170001']));

        $response->assertStatus(200)
            ->assertJsonPath('student.npm', '2210631170001');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'wr3.student_npm_search',
            'actor_role' => 'admin_wr3',
        ]);
    }

    public function test_superadmin_override_unlock_and_impersonation_are_audited(): void
    {
        $superadmin = User::where('role', User::ROLE_SUPERADMIN)->firstOrFail();
        $period = AcademicPeriod::firstOrFail();
        $period->update(['is_krs_open' => false]);

        $this->actingAs($superadmin)->post(route('siakad.superadmin.override.unlock'), [
            'target_type' => 'period',
            'target_id' => $period->id,
            'reason' => 'Perpanjangan masa KRS karena gangguan jaringan kampus',
        ])->assertRedirect();

        $this->assertTrue($period->fresh()->is_krs_open);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'superadmin.override_unlock',
            'reason' => 'Perpanjangan masa KRS karena gangguan jaringan kampus',
        ]);

        // Impersonate & stop impersonate
        $tu = User::where('role', User::ROLE_TU)->firstOrFail();
        $this->actingAs($superadmin)->post(route('siakad.superadmin.impersonate', $tu->id))
            ->assertRedirect(route('siakad.portal'));
        $this->assertAuthenticatedAs($tu);

        $this->post(route('siakad.superadmin.stop-impersonate'))
            ->assertRedirect(route('siakad.portal'));
        $this->assertAuthenticatedAs($superadmin);
    }

    public function test_akademik_attendance_correction_and_grade_locking(): void
    {
        $akademik = User::where('role', User::ROLE_AKADEMIK)->firstOrFail();
        $attendance = ClassAttendance::firstOrFail();
        $attendance->update(['status' => 'alpa']);

        $this->actingAs($akademik)->post(route('siakad.akademik.attendance.correct', $attendance->id), [
            'status' => 'izin',
            'reason' => 'Mahasiswa melampirkan surat tugas resmi lomba nasional.',
        ])->assertRedirect();

        $this->assertEquals('izin', $attendance->fresh()->status);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'akademik.attendance_correction',
            'target_id' => (string) $attendance->id,
        ]);

        $courseClass = CourseClass::firstOrFail();
        $this->actingAs($akademik)->post(route('siakad.akademik.grades.lock', $courseClass->id))
            ->assertRedirect();

        $lockedCount = StudentGrade::whereIn('study_plan_item_id', $courseClass->studyPlanItems()->pluck('id'))
            ->where('is_locked_by_akademik', true)
            ->count();
        $this->assertGreaterThan(0, $lockedCount);
    }

    public function test_tu_auto_letter_number_and_keuangan_auto_receipt(): void
    {
        $tu = User::where('role', User::ROLE_TU)->firstOrFail();
        $letter = LetterRequest::firstOrFail();

        $this->actingAs($tu)->post(route('siakad.tu.letters.issue', $letter->id))
            ->assertRedirect();

        $letter->refresh();
        $this->assertEquals('issued', $letter->status);
        $this->assertStringStartsWith('SRT/UKRI/', (string) $letter->letter_number);
        $this->assertNotEmpty($letter->qr_verification_code);

        $keuangan = User::where('role', User::ROLE_KEUANGAN)->firstOrFail();
        $bill = StudentBill::where('status', 'partial')->firstOrFail();
        $remaining = $bill->amount - $bill->paid_amount;

        $this->actingAs($keuangan)->post(route('siakad.keuangan.bills.verify-payment', $bill->id), [
            'amount' => $remaining,
        ])->assertRedirect();

        $this->assertEquals('paid', $bill->fresh()->status);
    }

    public function test_dosen_can_assign_and_revoke_asisten_dosen(): void
    {
        $dosen = User::where('email', 'dosen@ukri.ac.id')->firstOrFail();
        $mhs = User::where('username', '20241320009')->firstOrFail();
        $courseClass = CourseClass::firstOrFail();

        $this->actingAs($dosen)->post(route('siakad.dosen.asdos.assign'), [
            'user_id' => $mhs->id,
            'course_class_id' => $courseClass->id,
            'can_attendance' => true,
            'can_draft_grade' => true,
        ])->assertRedirect();

        $assignment = AssistantAssignment::where('user_id', $mhs->id)
            ->where('course_class_id', $courseClass->id)
            ->firstOrFail();
        $this->assertEquals('active', $assignment->status);
        $this->assertTrue(in_array('asisten_dosen', array_column($mhs->fresh()->available_roles, 'key'), true));

        $this->actingAs($dosen)->post(route('siakad.dosen.asdos.revoke', $assignment->id))
            ->assertRedirect();

        $this->assertEquals('revoked', $assignment->fresh()->status);
        $this->assertFalse(in_array('asisten_dosen', array_column($mhs->fresh()->available_roles, 'key'), true));
    }

    public function test_all_dedicated_per_menu_pages_render_correctly(): void
    {
        $superadmin = User::where('role', User::ROLE_SUPERADMIN)->firstOrFail();

        $pages = [
            'siakad.superadmin.users' => 'SuperAdmin/Users',
            'siakad.superadmin.audit-logs' => 'SuperAdmin/AuditLogs',
            'siakad.akademik.periode-nilai' => 'Akademik/PeriodeNilai',
            'siakad.akademik.koreksi-presensi' => 'Akademik/KoreksiPresensi',
            'siakad.admin.helpdesk' => 'Admin/Helpdesk',
            'siakad.tu.layanan-surat' => 'Tu/LayananSurat',
            'siakad.tu.nilai' => 'Tu/NilaiExport',
            'siakad.keuangan.tagihan' => 'Keuangan/TagihanPembayaran',
            'siakad.keuangan.dispensasi' => 'Keuangan/ValidasiDispensasi',
            'siakad.wr2.tunggakan' => 'Wr2/Tunggakan',
            'siakad.wr2.dispensasi' => 'Wr2/Dispensasi',
            'siakad.wr3.cari-mahasiswa' => 'Wr3/CariMahasiswa',
            'siakad.dosen.penilaian' => 'Lecturer/Penilaian',
            'siakad.dosen.asisten-dosen' => 'Lecturer/AsistenDosen',
            'siakad.asdos.nilai-draft' => 'Asdos/NilaiDraft',
        ];

        foreach ($pages as $routeName => $component) {
            $this->actingAs($superadmin)
                ->get(route($routeName))
                ->assertStatus(200)
                ->assertInertia(fn (Assert $page) => $page->component($component));
        }
    }

    public function test_tu_two_level_scoping_and_grade_update_export(): void
    {
        $tuIf = User::where('username', 'tu_if')->firstOrFail();
        $tuSi = User::where('username', 'tu_si')->firstOrFail();

        $gradeIf = StudentGrade::whereHas('studyPlanItem.studyPlan.student', fn ($q) => $q->where('department', 'Teknik Informatika'))->firstOrFail();

        // TU Prodi Informatika boleh memperbarui nilai mahasiswa Informatika (alasan wajib + audit log)
        $this->actingAs($tuIf)->post(route('siakad.tu.grades.update', $gradeIf->id), [
            'final_score' => 91.00,
            'reason' => 'Koreksi kesalahan input nilai praktikum oleh TU Prodi IF',
        ])->assertRedirect();

        $this->assertEquals('A', $gradeIf->fresh()->grade_letter);
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'tu.grade_updated',
            'target_id' => (string) $gradeIf->id,
        ]);

        // TU Prodi Sistem Informasi DITOLAK (403) mengakses/mengubah nilai mahasiswa Informatika
        $this->actingAs($tuSi)->post(route('siakad.tu.grades.update', $gradeIf->id), [
            'final_score' => 50.00,
            'reason' => 'Percobaan akses lintas prodi',
        ])->assertStatus(403);

        // TU Prodi Informatika bisa ekspor nilai sesuai lingkupnya
        $this->actingAs($tuIf)->get(route('siakad.tu.grades.export'))
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
