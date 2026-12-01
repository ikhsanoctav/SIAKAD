<?php

namespace Tests\Feature;

use App\Models\ClassAttendance;
use App\Models\ClassMeeting;
use App\Models\CourseClass;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudyPlan;
use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\SiakadDatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class MultiRoleAuthTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test bahwa 8 role sistem dapat disimpan dan menghasilkan role_label yang tepat.
     */
    public function test_user_model_supports_all_eight_roles_and_role_labels(): void
    {
        $roleMap = [
            User::ROLE_SUPERADMIN => 'Super Admin',
            User::ROLE_AKADEMIK => 'Admin Akademik (BAAK)',
            User::ROLE_ADMIN_SIAKAD => 'Admin SIAKAD (Puskom)',
            User::ROLE_TU => 'Tata Usaha (TU)',
            User::ROLE_KEUANGAN => 'Bagian Keuangan',
            User::ROLE_DOSEN => 'Dosen Pengampu',
            User::ROLE_ASISTEN_DOSEN => 'Asisten Dosen (Asdos)',
            User::ROLE_MAHASISWA => 'Mahasiswa',
        ];

        foreach ($roleMap as $role => $expectedLabel) {
            $user = User::create([
                'name' => 'User '.$role,
                'username' => 'user_'.$role,
                'email' => $role.'@ukri.ac.id',
                'role' => $role,
                'password' => Hash::make('password'),
            ]);

            $this->assertEquals($expectedLabel, $user->role_label);
        }
    }

    /**
     * Test helper methods role pada User model.
     */
    public function test_user_role_helper_methods(): void
    {
        $superadmin = User::create([
            'name' => 'Superadmin',
            'username' => 'superadmin_test',
            'email' => 'superadmin_test@ukri.ac.id',
            'role' => User::ROLE_SUPERADMIN,
            'password' => Hash::make('password'),
        ]);

        $this->assertTrue($superadmin->isSuperAdmin());
        $this->assertTrue($superadmin->isAkademik());
        $this->assertTrue($superadmin->isAdminSiakad());
        $this->assertTrue($superadmin->isTu());
        $this->assertTrue($superadmin->isKeuangan());
        $this->assertTrue($superadmin->isAdmin());
        $this->assertTrue($superadmin->hasRole('any_role_allowed_for_superadmin'));

        $asdos = User::create([
            'name' => 'Asisten Dosen',
            'username' => 'asdos_test',
            'email' => 'asdos_test@ukri.ac.id',
            'role' => User::ROLE_ASISTEN_DOSEN,
            'password' => Hash::make('password'),
        ]);

        $this->assertTrue($asdos->isAsdos());
        $this->assertFalse($asdos->isSuperAdmin());
        $this->assertFalse($asdos->isMahasiswa());
        $this->assertTrue($asdos->hasRole(User::ROLE_ASISTEN_DOSEN));
    }

    /**
     * Test seeder membuat seluruh 8 akun role dengan kredensial aktif.
     */
    public function test_siakad_database_seeder_creates_all_eight_roles(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $expectedRoles = [
            'superadmin',
            'akademik',
            'admin_siakad',
            'tu',
            'keuangan',
            'dosen',
            'asisten_dosen',
            'mahasiswa',
        ];

        foreach ($expectedRoles as $role) {
            $this->assertDatabaseHas('users', [
                'role' => $role,
            ]);
        }
    }

    /**
     * Test EnsureUserHasRole middleware memblokir user tanpa izin dan mengizinkan yang berwenang.
     */
    public function test_ensure_user_has_role_middleware_enforcement(): void
    {
        Route::get('/test-role-protected', function () {
            return response()->json(['status' => 'authorized']);
        })->middleware(['auth', 'role:admin_siakad']);

        // 1. Guest diarahkan ke halaman login
        $guestResponse = $this->get('/test-role-protected');
        $guestResponse->assertRedirect(route('login'));

        // 2. Mahasiswa ditolak dengan 403 Forbidden
        $mahasiswa = User::create([
            'name' => 'Mahasiswa Test',
            'username' => 'mhs_test',
            'email' => 'mhs@ukri.ac.id',
            'role' => User::ROLE_MAHASISWA,
            'password' => Hash::make('password'),
        ]);

        $mhsResponse = $this->actingAs($mahasiswa)->get('/test-role-protected');
        $mhsResponse->assertStatus(403);

        // 3. Admin SIAKAD diizinkan
        $adminSiakad = User::create([
            'name' => 'Admin SIAKAD Test',
            'username' => 'siakad_admin_test',
            'email' => 'admin_siakad@ukri.ac.id',
            'role' => User::ROLE_ADMIN_SIAKAD,
            'password' => Hash::make('password'),
        ]);

        $adminResponse = $this->actingAs($adminSiakad)->get('/test-role-protected');
        $adminResponse->assertStatus(200)->assertJson(['status' => 'authorized']);

        // 4. Superadmin selalu diizinkan (universal access)
        $superadmin = User::create([
            'name' => 'Super Admin Test',
            'username' => 'super_test',
            'email' => 'super@ukri.ac.id',
            'role' => User::ROLE_SUPERADMIN,
            'password' => Hash::make('password'),
        ]);

        $superResponse = $this->actingAs($superadmin)->get('/test-role-protected');
        $superResponse->assertStatus(200)->assertJson(['status' => 'authorized']);
    }

    /**
     * Test bahwa role_label di-share via HandleInertiaRequests ke frontend.
     */
    public function test_handle_inertia_requests_shares_user_role_label(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $keuangan = User::where('role', User::ROLE_KEUANGAN)->firstOrFail();

        $response = $this->actingAs($keuangan)->get(route('siakad.portal'));

        $response->assertStatus(200);
        $response->assertInertia(fn (Assert $page) => $page
            ->where('auth.user.role', 'keuangan')
            ->where('auth.user.role_label', 'Bagian Keuangan')
        );
    }

    /**
     * Test bahwa /dashboard secara pintar menampilkan komponen dashboard sesuai role yang login.
     */
    public function test_smart_dashboard_renders_appropriate_component_per_role(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $roleToComponent = [
            'superadmin' => 'SuperAdmin/Dashboard',
            'akademik' => 'Akademik/Dashboard',
            'admin_siakad' => 'Admin/Dashboard',
            'tu' => 'Tu/Dashboard',
            'keuangan' => 'Keuangan/Dashboard',
            'dosen' => 'Lecturer/Dashboard',
            'asisten_dosen' => 'Asdos/Dashboard',
            'mahasiswa' => 'Student/Dashboard',
        ];

        foreach ($roleToComponent as $role => $expectedComponent) {
            $user = User::where('role', $role)->firstOrFail();

            $response = $this->actingAs($user)->get(route('siakad.dashboard'));

            $response->assertStatus(200);
            $response->assertInertia(fn (Assert $page) => $page->component($expectedComponent));
        }
    }

    /**
     * Test rute dedicated tiap role dapat diakses dengan otorisasi yang benar.
     */
    public function test_dedicated_role_dashboard_routes(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $routesAndRoles = [
            'siakad.superadmin' => ['role' => 'superadmin', 'component' => 'SuperAdmin/Dashboard'],
            'siakad.akademik' => ['role' => 'akademik', 'component' => 'Akademik/Dashboard'],
            'siakad.admin' => ['role' => 'admin_siakad', 'component' => 'Admin/Dashboard'],
            'siakad.tu' => ['role' => 'tu', 'component' => 'Tu/Dashboard'],
            'siakad.keuangan' => ['role' => 'keuangan', 'component' => 'Keuangan/Dashboard'],
            'siakad.dosen' => ['role' => 'dosen', 'component' => 'Lecturer/Dashboard'],
            'siakad.asdos' => ['role' => 'asisten_dosen', 'component' => 'Asdos/Dashboard'],
        ];

        foreach ($routesAndRoles as $routeName => $data) {
            $user = User::where('role', $data['role'])->firstOrFail();

            $response = $this->actingAs($user)->get(route($routeName));

            $response->assertStatus(200);
            $response->assertInertia(fn (Assert $page) => $page->component($data['component']));
        }
    }

    /**
     * Test bahwa auth.profile selalu mencerminkan akun yang sedang login (bukan data hardcoded).
     */
    public function test_handle_inertia_requests_shares_dynamic_profile_for_logged_in_user(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $superadmin = User::where('username', 'superadmin')->firstOrFail();
        $this->actingAs($superadmin)
            ->get(route('siakad.dashboard'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.profile.npm', 'superadmin')
                ->where('auth.profile.name', $superadmin->name)
            );

        $mahasiswaUtama = User::where('username', '2210631170000')->firstOrFail();
        $this->actingAs($mahasiswaUtama)
            ->get(route('siakad.dashboard'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.profile.npm', '2210631170000')
                ->where('auth.profile.name', $mahasiswaUtama->name)
            );
    }

    /**
     * Test bahwa Superadmin dapat membuat dan memperbarui akun beserta biodata lengkap.
     */
    public function test_superadmin_can_create_and_update_user_with_complete_biodata(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $superadmin = User::where('username', 'superadmin')->firstOrFail();

        $this->actingAs($superadmin)
            ->post(route('siakad.superadmin.users.store'), [
                'name' => 'Siti Nurhaliza',
                'username' => '20249990001',
                'email' => 'siti.nurhaliza@ukri.ac.id',
                'phone' => '081234567890',
                'role' => User::ROLE_MAHASISWA,
                'password' => 'password',
                'gender' => 'Perempuan',
                'religion' => 'ISLAM',
                'birth_place' => 'Bandung',
                'birth_date' => '2005-05-12',
                'faculty' => 'FAKULTAS TEKNIK DAN ILMU KOMPUTER',
                'department' => 'TEKNIK INFORMATIKA',
                'entry_year' => 2024,
                'semester' => 3,
                'address' => 'Jl. Halimun No. 37',
                'province' => 'JAWA BARAT',
                'regency' => 'KOTA BANDUNG',
                'father_name' => 'Ahmad',
                'mother_name' => 'Aminah',
                'school_name' => 'SMAN 3 Bandung',
            ])
            ->assertRedirect();

        $createdUser = User::where('username', '20249990001')->firstOrFail();
        $this->assertSame('Perempuan', $createdUser->gender);
        $this->assertSame('SMAN 3 Bandung', $createdUser->school_name);
        $this->assertDatabaseHas('students', [
            'npm' => '20249990001',
            'name' => 'Siti Nurhaliza',
            'department' => 'TEKNIK INFORMATIKA',
        ]);

        $this->actingAs($superadmin)
            ->put(route('siakad.superadmin.users.update', $createdUser), [
                'name' => 'Siti Nurhaliza, S.Kom.',
                'username' => '20249990001',
                'email' => 'siti.nurhaliza@ukri.ac.id',
                'phone' => '089999999999',
                'role' => User::ROLE_MAHASISWA,
                'faculty' => 'FAKULTAS TEKNIK DAN ILMU KOMPUTER',
                'department' => 'SISTEM INFORMASI',
                'entry_year' => 2024,
                'semester' => 4,
                'school_name' => 'SMAN 5 Bandung',
            ])
            ->assertRedirect();

        $createdUser->refresh();
        $this->assertSame('Siti Nurhaliza, S.Kom.', $createdUser->name);
        $this->assertSame('SMAN 5 Bandung', $createdUser->school_name);

        $this->actingAs($createdUser)
            ->get(route('siakad.dashboard'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.profile.name', 'Siti Nurhaliza, S.Kom.')
                ->where('auth.profile.school_name', 'SMAN 5 Bandung')
                ->where('auth.profile.major', 'SISTEM INFORMASI')
            );
    }

    /**
     * Test bahwa pengguna yang login dapat mengganti foto profilnya.
     */
    public function test_authenticated_user_can_upload_profile_photo(): void
    {
        Storage::fake('public');
        $this->seed(SiakadDatabaseSeeder::class);

        $student = User::where('username', '2210631170001')->firstOrFail();

        $this->actingAs($student)
            ->post(route('siakad.profile.photo'), [
                'photo' => UploadedFile::fake()->image('avatar.jpg', 200, 200),
            ])
            ->assertRedirect();

        $student->refresh();
        $this->assertNotNull($student->photo_path);
        Storage::disk('public')->assertExists($student->photo_path);

        $this->actingAs($student)
            ->get(route('siakad.dashboard'))
            ->assertStatus(200)
            ->assertInertia(fn (Assert $page) => $page
                ->where('auth.profile.photo', '/storage/'.$student->photo_path)
            );
    }

    /**
     * Test bahwa hanya TU, Admin, dan Superadmin yang dapat mengedit biodata.
     */
    public function test_only_tu_admin_and_superadmin_can_update_biodata(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $mahasiswa = User::where('username', '2210631170001')->firstOrFail();
        $this->actingAs($mahasiswa)
            ->post(route('siakad.biodata.update'), ['tempatLahir' => 'Jakarta'])
            ->assertStatus(403);

        foreach (['tu', 'admin_siakad', 'akademik', 'superadmin'] as $allowedRole) {
            $staff = User::where('role', $allowedRole)->firstOrFail();
            $this->actingAs($staff)
                ->post(route('siakad.biodata.update'), ['tempatLahir' => 'Bandung'])
                ->assertRedirect();
        }
    }

    /**
     * Test bahwa dosen hanya bisa buka QR sesuai jadwal atau kelas pengganti yang disetujui.
     */
    public function test_lecturer_qr_activation_requires_matching_schedule_or_approved_replacement(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $dosen = User::where('role', User::ROLE_DOSEN)->firstOrFail();
        $akademik = User::where('role', User::ROLE_AKADEMIK)->firstOrFail();
        $courseClass = CourseClass::firstOrFail();
        $courseClass->update([
            'schedule_day' => 'Minggu',
            'schedule_time' => '01:00 - 01:30',
        ]);
        $meeting = $courseClass->meetings()->firstOrFail();

        // Di luar jadwal: gagal membuka sesi QR
        $this->actingAs($dosen)
            ->post(route('siakad.attendance.open-qr', $meeting))
            ->assertSessionHasErrors('schedule');
        $this->assertFalse((bool) $meeting->fresh()->is_qr_active);

        // Ajukan kelas pengganti untuk hari & jam saat ini
        $now = Carbon::now('Asia/Jakarta');
        $this->actingAs($dosen)
            ->post(route('siakad.attendance.replacement.request', $courseClass), [
                'replacement_date' => $now->format('Y-m-d'),
                'replacement_start_time' => $now->copy()->subMinutes(5)->format('H:i'),
                'replacement_end_time' => $now->copy()->addMinutes(55)->format('H:i'),
                'topic' => 'Pertemuan Pengganti',
                'replacement_reason' => 'Bentrok kegiatan kampus',
            ])
            ->assertRedirect();

        $replacementMeeting = $courseClass->meetings()->where('is_replacement', true)->latest('id')->firstOrFail();
        $this->assertSame('pending', $replacementMeeting->replacement_status);

        // Belum disetujui: masih gagal dibuka
        $this->actingAs($dosen)
            ->post(route('siakad.attendance.open-qr', $replacementMeeting))
            ->assertSessionHasErrors('schedule');

        // Disetujui oleh Admin Akademik (BAAK)
        $this->actingAs($akademik)
            ->post(route('siakad.akademik.replacement.decide', $replacementMeeting), ['decision' => 'approved'])
            ->assertRedirect();

        // Sekarang berhasil dibuka
        $this->actingAs($dosen)
            ->post(route('siakad.attendance.open-qr', $replacementMeeting))
            ->assertSessionHasNoErrors();
        $this->assertTrue((bool) $replacementMeeting->fresh()->is_qr_active);
    }

    /**
     * Test bahwa mahasiswa dapat mengajukan perwalian sesuai periode aktif (Ganjil/Genap) maks 24 SKS.
     */
    public function test_student_can_submit_perwalian_matching_period_up_to_24_sks(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $studentUser = User::where('username', '2210631170001')->firstOrFail();
        $student = Student::where('npm', '2210631170001')->firstOrFail();
        StudyPlan::where('student_id', $student->id)->delete();

        $evenClass = CourseClass::whereHas('course', fn ($q) => $q->whereIn('semester', [2, 4, 6, 8]))->firstOrFail();

        $this->actingAs($studentUser)
            ->post(route('siakad.perwalian.submit'), [
                'class_ids' => [$evenClass->id],
                'notes' => 'Mohon ACC perwalian semester Genap',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('study_plans', [
            'student_id' => $student->id,
            'status' => 'submitted',
            'semester_type' => 'Genap',
        ]);

        // Selama belum di-ACC, mahasiswa masih bisa mengubah pilihan mata kuliah
        $anotherEvenClass = CourseClass::whereHas('course', fn ($q) => $q->whereIn('semester', [2, 4, 6, 8]))
            ->where('id', '!=', $evenClass->id)
            ->firstOrFail();

        $this->actingAs($studentUser)
            ->post(route('siakad.perwalian.submit'), [
                'class_ids' => [$evenClass->id, $anotherEvenClass->id],
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        // Setelah di-ACC, mahasiswa tidak bisa mengubah lagi
        $plan = StudyPlan::where('student_id', $student->id)->where('semester_type', 'Genap')->firstOrFail();
        $plan->update(['status' => 'approved']);

        $this->actingAs($studentUser)
            ->post(route('siakad.perwalian.submit'), [
                'class_ids' => [$evenClass->id],
            ])
            ->assertSessionHasErrors('perwalian');
    }

    /**
     * Test bahwa seluruh dosen di seeder memiliki akun login yang sinkron dan Admin SIAKAD memiliki akses Super Admin (termasuk ubah jadwal & absensi).
     */
    public function test_all_lecturers_have_synced_accounts_and_admin_siakad_has_superadmin_access(): void
    {
        $this->seed(SiakadDatabaseSeeder::class);

        $expectedLecturerEmails = [
            'dosen@ukri.ac.id',
            'popon.dauni@ukri.ac.id',
            'dosen.siti@ukri.ac.id',
            'dosen.budi@ukri.ac.id',
            'ratna.k@ukri.ac.id',
        ];

        foreach ($expectedLecturerEmails as $email) {
            $this->assertDatabaseHas('users', [
                'email' => $email,
                'role' => User::ROLE_DOSEN,
            ]);
        }

        $adminSiakad = User::where('role', User::ROLE_ADMIN_SIAKAD)->firstOrFail();
        $this->assertTrue($adminSiakad->isSuperAdmin());

        // Admin SIAKAD dapat mengakses halaman Superadmin Users
        $this->actingAs($adminSiakad)
            ->get(route('siakad.superadmin.users'))
            ->assertStatus(200);

        // Admin SIAKAD dapat mengubah jadwal kelas
        $courseClass = CourseClass::firstOrFail();
        $lecturer = Lecturer::firstOrFail();

        $this->actingAs($adminSiakad)
            ->post(route('siakad.jadwal.update', $courseClass), [
                'schedule_day' => 'Rabu',
                'schedule_time' => '09:00 - 11:30 WIB',
                'room' => 'Ruang 401 Gedung A',
                'class_code' => $courseClass->class_code,
                'lecturer_id' => $lecturer->id,
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('course_classes', [
            'id' => $courseClass->id,
            'schedule_day' => 'Rabu',
            'schedule_time' => '09:00 - 11:30 WIB',
            'room' => 'Ruang 401 Gedung A',
        ]);

        // Admin SIAKAD dapat mengubah presensi/absensi manual
        $meeting = ClassMeeting::firstOrFail();
        $student = Student::firstOrFail();

        $this->actingAs($adminSiakad)
            ->post(route('siakad.attendance.save-manual', $meeting), [
                'attendances' => [
                    [
                        'student_id' => $student->id,
                        'status' => 'izin',
                        'notes' => 'Diubah oleh Admin SIAKAD',
                    ],
                ],
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('class_attendances', [
            'class_meeting_id' => $meeting->id,
            'student_id' => $student->id,
            'status' => 'izin',
        ]);

        // Admin SIAKAD dapat menambah/mengubah absensi mahasiswa secara langsung
        $this->actingAs($adminSiakad)
            ->post(route('siakad.akademik.attendance.upsert', $meeting), [
                'student_id' => $student->id,
                'status' => 'hadir',
                'reason' => 'Mahasiswa hadir namun kendala scan QR',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $attendance = ClassAttendance::where('class_meeting_id', $meeting->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $this->assertSame('hadir', $attendance->status);

        // Admin SIAKAD dapat memindahkan presensi jika tercatat di kelas/pertemuan yang keliru
        $otherMeeting = ClassMeeting::where('id', '!=', $meeting->id)->firstOrFail();

        $this->actingAs($adminSiakad)
            ->post(route('siakad.akademik.attendance.move', $attendance), [
                'target_meeting_id' => $otherMeeting->id,
                'status' => 'hadir',
                'reason' => 'Mahasiswa keliru absen di kelas sebelumnya',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('class_attendances', [
            'class_meeting_id' => $otherMeeting->id,
            'student_id' => $student->id,
            'status' => 'hadir',
        ]);

        // Admin SIAKAD dapat menghapus presensi yang keliru
        $movedAttendance = ClassAttendance::where('class_meeting_id', $otherMeeting->id)
            ->where('student_id', $student->id)
            ->firstOrFail();

        $this->actingAs($adminSiakad)
            ->delete(route('siakad.akademik.attendance.delete', $movedAttendance), [
                'reason' => 'Catatan absensi ganda dan keliru',
            ])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertDatabaseMissing('class_attendances', [
            'id' => $movedAttendance->id,
        ]);
    }
}
