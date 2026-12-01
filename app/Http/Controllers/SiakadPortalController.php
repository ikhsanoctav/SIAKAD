<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Announcement;
use App\Models\AssistantAssignment;
use App\Models\AuditLog;
use App\Models\ClassAttendance;
use App\Models\ClassMeeting;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Dispensation;
use App\Models\HelpdeskTicket;
use App\Models\Lecturer;
use App\Models\LetterRequest;
use App\Models\Student;
use App\Models\StudentBill;
use App\Models\StudentGrade;
use App\Models\StudyPlan;
use App\Models\User;
use App\Services\AuditLogService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class SiakadPortalController extends Controller
{
    /**
     * Data umum yang digunakan di seluruh modul mahasiswa SIAKAD.
     *
     * @return array<string, mixed>
     */
    private function getCommonData(): array
    {
        $lecturers = Lecturer::withCount(['advisees', 'courseClasses'])->get();
        $academicPeriod = AcademicPeriod::current();
        $activeYear = $academicPeriod?->academic_year ?? '2025/2026';
        $activeSemesterType = $academicPeriod?->semester_type ?? 'Genap';

        $classes = CourseClass::with([
            'course',
            'lecturer',
            'studyPlanItems.studyPlan.student',
            'studyPlanItems.studentGrade',
            'meetings.attendances.student',
        ])
            ->where('academic_year', $activeYear)
            ->where('semester_type', $activeSemesterType)
            ->get();
        $studyPlans = StudyPlan::with(['student.advisor', 'advisor', 'items.courseClass.course', 'items.courseClass.lecturer', 'items.studentGrade'])
            ->where('academic_year', $activeYear)
            ->where('semester_type', $activeSemesterType)
            ->get();
        $courses = Course::withCount('courseClasses')->get();

        $currentUser = request()->user();
        $activeRole = $currentUser ? ((request()->hasSession() ? request()->session()->get('active_role') : null) ?: $currentUser->role) : null;
        $applyTuScope = $currentUser && $activeRole === User::ROLE_TU;

        $auditLogs = AuditLog::latest('created_at')->limit(25)->get();
        $dispensations = Dispensation::with(['student', 'wr2Approver', 'keuanganValidator'])->latest()->get();
        $studentBills = StudentBill::with(['student', 'payments'])->latest()->get();
        $letterRequests = LetterRequest::with(['student', 'issuer'])->latest()->get()
            ->when($applyTuScope, fn ($col) => $col->filter(fn ($l) => $l->student && $currentUser->canAccessScope($l->student->department, $l->student->faculty))->values());
        $scopedGrades = StudentGrade::with(['studyPlanItem.studyPlan.student', 'studyPlanItem.courseClass.course'])->latest()->get()
            ->when($applyTuScope, fn ($col) => $col->filter(fn ($g) => ($st = $g->studyPlanItem?->studyPlan?->student) && $currentUser->canAccessScope($st->department, $st->faculty))->values());
        $helpdeskTickets = HelpdeskTicket::with('user')->latest()->get();
        $assistantAssignments = AssistantAssignment::with(['user', 'courseClass.course', 'assignedBy'])->latest()->get();
        $announcements = Announcement::where('is_active', true)->latest()->get();
        $allUsers = User::withTrashed()->with('userRoles')->orderBy('id')->get();

        $students = Student::all();
        $studentStats = [
            'by_department' => $students->groupBy('department')->map->count(),
            'by_entry_year' => $students->groupBy('entry_year')->map->count(),
            'by_status' => $students->groupBy('status')->map->count(),
        ];

        $stats = [
            'total_students' => $students->count(),
            'total_lecturers' => $lecturers->count(),
            'total_classes' => $classes->count(),
            'total_courses' => $courses->count(),
            'approved_krs' => $studyPlans->where('status', 'approved')->count(),
            'pending_krs' => $studyPlans->where('status', '!=', 'approved')->count(),
            'total_arrears_count' => $studentBills->whereIn('status', ['unpaid', 'partial'])->count(),
            'total_arrears_amount' => $studentBills->whereIn('status', ['unpaid', 'partial'])->sum(fn ($b) => max(0, $b->amount - $b->paid_amount)),
            'pending_dispensations' => $dispensations->where('status', 'pending_wr2')->count(),
            'api_key' => env('SIAKAD_API_KEY', 'siakad_ukri_secret_token_2026'),
            'academic_year' => $academicPeriod?->academic_year ?? '2025/2026',
            'semester' => $academicPeriod?->semester_type ?? 'Genap',
        ];

        return compact(
            'studyPlans',
            'classes',
            'lecturers',
            'courses',
            'stats',
            'academicPeriod',
            'auditLogs',
            'dispensations',
            'studentBills',
            'letterRequests',
            'scopedGrades',
            'helpdeskTickets',
            'assistantAssignments',
            'announcements',
            'allUsers',
            'studentStats',
            'students'
        );
    }

    /**
     * Portal Utama (Inertia component 'Portal' untuk kompatibilitas test & entrypoint)
     */
    public function portal(Request $request): Response
    {
        return Inertia::render('Portal', $this->getCommonData());
    }

    /**
     * 1. Dashboard Pintar Berbasis Peran Pengguna (10 Multi-Role + Active Role Switcher)
     */
    public function dashboard(Request $request): Response
    {
        $user = $request->user();
        $commonData = $this->getCommonData();

        if ($user) {
            $activeRole = $request->session()->get('active_role') ?: $user->role;

            return match ($activeRole) {
                'superadmin' => Inertia::render('SuperAdmin/Dashboard', $commonData),
                'akademik', 'admin_akademik' => Inertia::render('Akademik/Dashboard', $commonData),
                'admin_siakad', 'admin' => Inertia::render('Admin/Dashboard', $commonData),
                'tu', 'tata_usaha' => Inertia::render('Tu/Dashboard', $commonData),
                'keuangan' => Inertia::render('Keuangan/Dashboard', $commonData),
                'admin_wr2', 'wr2', 'wr_2' => Inertia::render('Wr2/Dashboard', $commonData),
                'admin_wr3', 'wr3', 'wr_3' => Inertia::render('Wr3/Dashboard', $commonData),
                'dosen', 'lecturer' => Inertia::render('Lecturer/Dashboard', $commonData),
                'asisten_dosen', 'asdos' => Inertia::render('Asdos/Dashboard', $commonData),
                default => Inertia::render('Student/Dashboard', $commonData),
            };
        }

        return Inertia::render('Student/Dashboard', $commonData);
    }

    /**
     * Dashboard Spesifik Admin WR II (Wakil Rektor 2)
     */
    public function wr2Dashboard(Request $request): Response
    {
        return Inertia::render('Wr2/Dashboard', $this->getCommonData());
    }

    /**
     * Dashboard Spesifik Admin WR III (Kemahasiswaan)
     */
    public function wr3Dashboard(Request $request): Response
    {
        return Inertia::render('Wr3/Dashboard', $this->getCommonData());
    }

    /**
     * Dashboard Spesifik Super Administrator
     */
    public function superadminDashboard(Request $request): Response
    {
        return Inertia::render('SuperAdmin/Dashboard', $this->getCommonData());
    }

    public function superadminUsers(Request $request): Response
    {
        return Inertia::render('SuperAdmin/Users', $this->getCommonData());
    }

    public function superadminAuditLogs(Request $request): Response
    {
        return Inertia::render('SuperAdmin/AuditLogs', $this->getCommonData());
    }

    public function akademikPeriodeNilai(Request $request): Response
    {
        return Inertia::render('Akademik/PeriodeNilai', $this->getCommonData());
    }

    public function akademikKoreksiPresensi(Request $request): Response
    {
        return Inertia::render('Akademik/KoreksiPresensi', $this->getCommonData());
    }

    public function adminHelpdesk(Request $request): Response
    {
        return Inertia::render('Admin/Helpdesk', $this->getCommonData());
    }

    public function tuLayananSurat(Request $request): Response
    {
        return Inertia::render('Tu/LayananSurat', $this->getCommonData());
    }

    public function tuNilai(Request $request): Response
    {
        return Inertia::render('Tu/NilaiExport', $this->getCommonData());
    }

    public function keuanganTagihan(Request $request): Response
    {
        return Inertia::render('Keuangan/TagihanPembayaran', $this->getCommonData());
    }

    public function keuanganDispensasi(Request $request): Response
    {
        return Inertia::render('Keuangan/ValidasiDispensasi', $this->getCommonData());
    }

    public function wr2Tunggakan(Request $request): Response
    {
        return Inertia::render('Wr2/Tunggakan', $this->getCommonData());
    }

    public function wr2Dispensasi(Request $request): Response
    {
        return Inertia::render('Wr2/Dispensasi', $this->getCommonData());
    }

    public function wr3CariMahasiswa(Request $request): Response
    {
        return Inertia::render('Wr3/CariMahasiswa', $this->getCommonData());
    }

    public function dosenPenilaian(Request $request): Response
    {
        return Inertia::render('Lecturer/Penilaian', $this->getCommonData());
    }

    public function dosenAsistenDosen(Request $request): Response
    {
        return Inertia::render('Lecturer/AsistenDosen', $this->getCommonData());
    }

    public function asdosNilaiDraft(Request $request): Response
    {
        return Inertia::render('Asdos/NilaiDraft', $this->getCommonData());
    }

    /**
     * Dashboard Spesifik Admin Akademik (BAAK)
     */
    public function akademikDashboard(Request $request): Response
    {
        return Inertia::render('Akademik/Dashboard', $this->getCommonData());
    }

    /**
     * Dashboard Spesifik Admin SIAKAD (Puskom)
     */
    public function adminDashboard(Request $request): Response
    {
        return Inertia::render('Admin/Dashboard', $this->getCommonData());
    }

    /**
     * Dashboard Spesifik Tata Usaha (TU)
     */
    public function tuDashboard(Request $request): Response
    {
        return Inertia::render('Tu/Dashboard', $this->getCommonData());
    }

    /**
     * Dashboard Spesifik Bagian Keuangan (BPP)
     */
    public function keuanganDashboard(Request $request): Response
    {
        return Inertia::render('Keuangan/Dashboard', $this->getCommonData());
    }

    /**
     * Dashboard Spesifik Dosen Pengampu & Wali
     */
    public function lecturerDashboard(Request $request): Response
    {
        return Inertia::render('Lecturer/Dashboard', $this->getCommonData());
    }

    /**
     * Dashboard Spesifik Asisten Dosen (Asdos)
     */
    public function asdosDashboard(Request $request): Response
    {
        return Inertia::render('Asdos/Dashboard', $this->getCommonData());
    }

    /**
     * 2. Data Mahasiswa (Biodata)
     */
    public function biodata(Request $request): Response
    {
        return Inertia::render('Student/Biodata', $this->getCommonData());
    }

    /**
     * 3. Data Hasil Studi (DHS)
     */
    public function dhs(Request $request): Response
    {
        return Inertia::render('Student/Dhs', $this->getCommonData());
    }

    /**
     * 4. Riwayat & Histori Pembayaran Kuliah
     */
    public function historyPembayaran(Request $request): Response
    {
        return Inertia::render('Student/HistoryPembayaran', $this->getCommonData());
    }

    /**
     * 5. Jadwal Perkuliahan Mahasiswa
     */
    public function jadwal(Request $request): Response
    {
        return Inertia::render('Student/Jadwal', $this->getCommonData());
    }

    /**
     * Perbarui jadwal kelas perkuliahan (Admin SIAKAD / Superadmin / BAAK).
     */
    public function updateSchedule(Request $request, CourseClass $courseClass): RedirectResponse
    {
        $data = $request->validate([
            'schedule_day' => ['required', 'string', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'schedule_time' => ['required', 'string', 'max:50'],
            'room' => ['required', 'string', 'max:100'],
            'class_code' => ['required', 'string', 'max:30'],
            'lecturer_id' => ['required', 'integer', 'exists:lecturers,id'],
        ]);

        $oldValues = $courseClass->only(['schedule_day', 'schedule_time', 'room', 'class_code', 'lecturer_id']);

        $courseClass->update($data);

        AuditLogService::record(
            $request,
            'schedule.updated',
            'CourseClass',
            $courseClass->id,
            'Pembaruan jadwal perkuliahan kelas '.$courseClass->siakad_class_id,
            $oldValues,
            $data
        );

        return back()->with('success', 'Jadwal kelas '.$courseClass->siakad_class_id.' berhasil diperbarui.');
    }

    /**
     * 6. Kalender Akademik Universitas
     */
    public function kalenderAkademik(Request $request): Response
    {
        return Inertia::render('Student/KalenderAkademik', $this->getCommonData());
    }

    /**
     * 7. Kartu Peserta Ujian (UTS / UAS)
     */
    public function kartuUjian(Request $request): Response
    {
        return Inertia::render('Student/KartuUjian', $this->getCommonData());
    }

    /**
     * 8. Rekap Presensi & Kehadiran Perkuliahan
     */
    public function kehadiran(Request $request): Response
    {
        return Inertia::render('Student/Kehadiran', $this->getCommonData());
    }

    /**
     * 9. Kartu Hasil Studi (KHS)
     */
    public function khs(Request $request): Response
    {
        return Inertia::render('Student/Khs', $this->getCommonData());
    }

    /**
     * 10. Kartu Rencana Studi (KRS)
     */
    public function krs(Request $request): Response
    {
        return Inertia::render('Student/Krs', $this->getCommonData());
    }

    /**
     * 11. Pengajuan Cuti Akademik
     */
    public function pengajuanCuti(Request $request): Response
    {
        return Inertia::render('Student/PengajuanCuti', $this->getCommonData());
    }

    /**
     * 12. Perjanjian Pembayaran & Cicilan BPP
     */
    public function perjanjianPembayaran(Request $request): Response
    {
        return Inertia::render('Student/PerjanjianPembayaran', $this->getCommonData());
    }

    /**
     * 13. Perwalian & Persetujuan KRS Dosen Wali
     */
    public function perwalian(Request $request): Response
    {
        return Inertia::render('Student/Perwalian', $this->getCommonData());
    }

    /**
     * 14. SIAKAD REST API Gateway & Live Tester
     */
    public function apiGateway(Request $request): Response
    {
        return Inertia::render('Admin/ApiGateway', $this->getCommonData());
    }

    /**
     * Backwards-compatible index endpoint
     */
    public function index(Request $request): Response
    {
        return $this->dashboard($request);
    }

    /**
     * Aksi cepat toggle status approval perwalian (Simulasi Dosen Wali / BAAK).
     */
    public function toggleApproval(Request $request, StudyPlan $studyPlan): RedirectResponse
    {
        if ($studyPlan->status === 'approved') {
            $studyPlan->update([
                'status' => 'draft',
                'approved_at' => null,
                'advisor_notes' => 'Perwalian dibuka kembali untuk revisi rencana studi mahasiswa.',
            ]);
            $msg = "Perwalian Mahasiswa {$studyPlan->student->name} (NPM: {$studyPlan->student->npm}) dialihkan ke status DRAFT (Revisi).";
        } else {
            $studyPlan->update([
                'status' => 'approved',
                'approved_at' => now(),
                'advisor_id' => $studyPlan->student->advisor_id,
                'advisor_notes' => 'KRS disetujui resmi (ACC Perwalian) oleh Dosen Wali.',
            ]);
            $msg = "Perwalian Mahasiswa {$studyPlan->student->name} (NPM: {$studyPlan->student->npm}) berhasil di-ACC (Disetujui).";
        }

        return back()->with('success', $msg);
    }

    /**
     * Mahasiswa Mengajukan Perwalian / KRS (otomatis sesuai periode Ganjil/Genap, maksimal 24 SKS).
     */
    public function submitPerwalian(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'class_ids' => ['required', 'array', 'min:1'],
            'class_ids.*' => ['integer', 'exists:course_classes,id'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        $user = $request->user();
        $student = Student::where('npm', $user->username)->orWhere('email', $user->email)->first();

        if (! $student) {
            return back()->withErrors(['perwalian' => 'Data mahasiswa tidak ditemukan untuk akun ini.']);
        }

        $period = AcademicPeriod::current();
        $semesterType = $period?->semester_type ?? 'Genap';
        $academicYear = $period?->academic_year ?? '2025/2026';

        $existingPlan = StudyPlan::where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester_type', $semesterType)
            ->first();

        if ($existingPlan && $existingPlan->status === 'approved') {
            return back()->withErrors([
                'perwalian' => 'KRS Perwalian Anda sudah di-ACC oleh Dosen Wali dan tidak dapat diubah kembali.',
            ]);
        }

        $expectOdd = strcasecmp($semesterType, 'Ganjil') === 0;

        $selectedClasses = CourseClass::with('course')->whereIn('id', $data['class_ids'])->get();

        foreach ($selectedClasses as $cc) {
            $courseSem = (int) ($cc->course?->semester ?? 0);
            $isOdd = $courseSem % 2 === 1;
            if ($courseSem > 0 && $isOdd !== $expectOdd) {
                return back()->withErrors([
                    'perwalian' => "Mata kuliah {$cc->course?->name} (Semester {$courseSem}) tidak sesuai dengan periode aktif ({$semesterType}).",
                ]);
            }
        }

        $totalCredits = (int) $selectedClasses->sum(fn (CourseClass $cc) => (int) ($cc->course?->credits ?? 0));

        if ($totalCredits > 24) {
            return back()->withErrors([
                'perwalian' => "Total SKS yang dipilih ({$totalCredits} SKS) melebihi batas maksimal 24 SKS per semester.",
            ]);
        }

        $studyPlan = StudyPlan::updateOrCreate(
            [
                'student_id' => $student->id,
                'academic_year' => $academicYear,
                'semester_type' => $semesterType,
            ],
            [
                'total_credits' => $totalCredits,
                'status' => 'submitted',
                'submitted_at' => now(),
                'approved_at' => null,
                'advisor_id' => $student->advisor_id,
                'advisor_notes' => $data['notes'] ?? 'Pengajuan perwalian menunggu ACC Dosen Wali.',
            ]
        );

        $studyPlan->items()->delete();
        foreach ($selectedClasses as $cc) {
            $studyPlan->items()->create([
                'siakad_krs_id' => 'KRS-'.$student->npm.'-'.$cc->id,
                'course_class_id' => $cc->id,
                'status' => 'active',
            ]);
        }

        return back()->with('success', "Pengajuan Perwalian ({$totalCredits} SKS • {$selectedClasses->count()} mata kuliah) berhasil dikirim ke Dosen Wali.");
    }

    /**
     * Buka Sesi Presensi Barcode / QR Code (Dosen / Asdos)
     * Hanya diizinkan sesuai jadwal hari & jam mata kuliah, atau pada kelas pengganti yang sudah disetujui.
     */
    public function openQrSession(Request $request, ClassMeeting $meeting): RedirectResponse
    {
        $user = $request->user();
        $activeRole = $user ? ($request->session()->get('active_role') ?: $user->role) : null;

        if (! in_array($activeRole, [User::ROLE_SUPERADMIN, User::ROLE_ADMIN_SIAKAD, 'admin'], true)) {
            [$allowed, $reason] = $this->checkMeetingScheduleWindow($meeting);
            if (! $allowed) {
                return back()->withErrors(['schedule' => $reason]);
            }
        }

        if (empty($meeting->qr_code_token)) {
            $courseClass = $meeting->courseClass;
            $classCode = $courseClass ? $courseClass->siakad_class_id : 'SKD';
            $meeting->qr_code_token = 'QR-ATT-'.$classCode.'-P'.str_pad($meeting->meeting_number, 2, '0', STR_PAD_LEFT).'-'.strtoupper(Str::random(4));
        }

        $meeting->is_qr_active = true;
        $meeting->qr_expires_at = now()->addMinutes(45);
        $meeting->method = 'qr';
        $meeting->save();

        return back()->with('success', 'Sesi Barcode / QR Code Pertemuan '.$meeting->meeting_number.' aktif dibuka!');
    }

    /**
     * Ajukan Pertemuan / Kelas Pengganti di luar jadwal reguler (Dosen / Asdos).
     */
    public function requestReplacementClass(Request $request, CourseClass $courseClass): RedirectResponse
    {
        $data = $request->validate([
            'replacement_date' => ['required', 'date'],
            'replacement_start_time' => ['required', 'string', 'max:10'],
            'replacement_end_time' => ['required', 'string', 'max:10'],
            'topic' => ['required', 'string', 'max:255'],
            'replacement_reason' => ['required', 'string', 'max:500'],
        ]);

        $nextNumber = (int) ($courseClass->meetings()->max('meeting_number') ?? 0) + 1;

        $meeting = ClassMeeting::create([
            'course_class_id' => $courseClass->id,
            'meeting_number' => $nextNumber,
            'meeting_date' => $data['replacement_date'],
            'start_time' => $data['replacement_start_time'],
            'end_time' => $data['replacement_end_time'],
            'topic' => '[Kelas Pengganti] '.$data['topic'],
            'method' => 'qr',
            'is_qr_active' => false,
            'is_replacement' => true,
            'replacement_status' => 'pending',
            'replacement_reason' => $data['replacement_reason'],
            'replacement_date' => $data['replacement_date'],
            'replacement_start_time' => $data['replacement_start_time'],
            'replacement_end_time' => $data['replacement_end_time'],
            'requested_by' => $request->user()?->id,
        ]);

        AuditLogService::record(
            $request,
            'dosen.replacement_requested',
            'ClassMeeting',
            $meeting->id,
            "Pengajuan kelas pengganti {$courseClass->course?->name} tanggal {$data['replacement_date']}",
            null,
            ['replacement_date' => $data['replacement_date'], 'time' => "{$data['replacement_start_time']}-{$data['replacement_end_time']}"]
        );

        return back()->with('success', "Pengajuan Kelas Pengganti (Pertemuan {$nextNumber}) berhasil dikirim. Menunggu persetujuan BAAK/Admin.");
    }

    /**
     * Setujui atau Tolak Pengajuan Kelas Pengganti (Admin Akademik / TU / Superadmin).
     */
    public function decideReplacementClass(Request $request, ClassMeeting $meeting): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'string', 'in:approved,rejected'],
        ]);

        $old = ['replacement_status' => $meeting->replacement_status];
        $meeting->update([
            'replacement_status' => $data['decision'],
            'approved_by' => $request->user()?->id,
        ]);

        AuditLogService::record(
            $request,
            'akademik.replacement_decided',
            'ClassMeeting',
            $meeting->id,
            "Keputusan kelas pengganti Pertemuan {$meeting->meeting_number}: {$data['decision']}",
            $old,
            ['replacement_status' => $data['decision']]
        );

        $label = $data['decision'] === 'approved' ? 'disetujui' : 'ditolak';

        return back()->with('success', "Pengajuan Kelas Pengganti Pertemuan {$meeting->meeting_number} telah {$label}.");
    }

    /**
     * Validasi apakah waktu saat ini sesuai dengan jadwal kelas reguler atau kelas pengganti yang disetujui.
     *
     * @return array{0: bool, 1: string}
     */
    private function checkMeetingScheduleWindow(ClassMeeting $meeting): array
    {
        $now = Carbon::now('Asia/Jakarta');
        $courseClass = $meeting->courseClass;

        if ($meeting->is_replacement) {
            if ($meeting->replacement_status !== 'approved') {
                return [false, 'Pertemuan pengganti ini belum disetujui. Silakan tunggu persetujuan Admin Akademik (BAAK) terlebih dahulu.'];
            }

            $repDate = $meeting->replacement_date?->format('Y-m-d');
            if ($repDate !== $now->format('Y-m-d')) {
                return [false, "Kelas pengganti hanya dapat diaktifkan pada tanggal {$repDate}."];
            }

            if (! $this->isTimeInRange($now, (string) $meeting->replacement_start_time, (string) $meeting->replacement_end_time)) {
                return [false, "Kelas pengganti hanya dapat diaktifkan pada jam {$meeting->replacement_start_time} - {$meeting->replacement_end_time} WIB."];
            }

            return [true, ''];
        }

        if (! $courseClass) {
            return [false, 'Data kelas tidak ditemukan.'];
        }

        $dayNames = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $todayName = $dayNames[$now->dayOfWeek] ?? '';

        if (strcasecmp(trim((string) $courseClass->schedule_day), $todayName) !== 0) {
            return [false, "Absen hanya dapat diaktifkan pada hari jadwal kuliah ({$courseClass->schedule_day}, {$courseClass->schedule_time}). Jika di luar jadwal, silakan Ajukan Kelas Pengganti."];
        }

        $parts = preg_split('/\s*-\s*/', trim((string) $courseClass->schedule_time));
        if (count($parts) === 2 && ! $this->isTimeInRange($now, $parts[0], $parts[1])) {
            return [false, "Absen hanya dapat diaktifkan sesuai jam kuliah ({$courseClass->schedule_time} WIB). Jika di luar jam tersebut, silakan Ajukan Kelas Pengganti."];
        }

        return [true, ''];
    }

    private function isTimeInRange(Carbon $now, string $start, string $end): bool
    {
        try {
            $startAt = Carbon::createFromFormat('H:i', trim($start), 'Asia/Jakarta')
                ->setDate($now->year, $now->month, $now->day)
                ->subMinutes(15);
            $endAt = Carbon::createFromFormat('H:i', trim($end), 'Asia/Jakarta')
                ->setDate($now->year, $now->month, $now->day);

            return $now->betweenIncluded($startAt, $endAt);
        } catch (\Throwable) {
            return true;
        }
    }

    /**
     * Tutup Sesi Presensi Barcode / QR Code (Dosen / Asdos)
     */
    public function closeQrSession(Request $request, ClassMeeting $meeting): RedirectResponse
    {
        $meeting->is_qr_active = false;
        $meeting->save();

        return back()->with('success', 'Sesi Barcode / QR Code Pertemuan '.$meeting->meeting_number.' telah ditutup.');
    }

    /**
     * Simpan Presensi Manual Dropdown Mahasiswa (Dosen / Asdos)
     */
    public function saveManualAttendance(Request $request, ClassMeeting $meeting): RedirectResponse
    {
        $data = $request->validate([
            'attendances' => ['required', 'array'],
            'attendances.*.student_id' => ['required', 'integer'],
            'attendances.*.status' => ['required', 'string', 'in:hadir,sakit,izin,alpa'],
            'attendances.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        foreach ($data['attendances'] as $row) {
            ClassAttendance::updateOrCreate(
                [
                    'class_meeting_id' => $meeting->id,
                    'student_id' => $row['student_id'],
                ],
                [
                    'status' => $row['status'],
                    'method' => 'manual_dropdown',
                    'notes' => $row['notes'] ?? null,
                    'scanned_at' => $row['status'] === 'hadir' ? now() : null,
                ]
            );
        }

        return back()->with('success', 'Presensi manual Pertemuan '.$meeting->meeting_number.' berhasil disimpan!');
    }

    /**
     * Mahasiswa Melakukan Presensi Mandiri Menggunakan Barcode / Token
     */
    public function submitAttendanceToken(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'token' => ['required', 'string'],
        ]);

        $token = trim($data['token']);
        $meeting = ClassMeeting::where('qr_code_token', $token)
            ->where('is_qr_active', true)
            ->first();

        if (! $meeting) {
            return back()->withErrors(['token' => 'Kode Barcode / QR tidak valid atau sesi presensi telah ditutup oleh Dosen.']);
        }

        $user = $request->user();
        $student = null;
        if ($user) {
            $student = Student::where('email', $user->email)->orWhere('npm', $user->username)->first();
        }

        if (! $student) {
            $firstRoster = $meeting->courseClass?->activeRoster()->first();
            $student = $firstRoster?->studyPlan?->student ?? Student::first();
        }

        if (! $student) {
            return back()->withErrors(['token' => 'Data mahasiswa tidak ditemukan untuk presensi ini.']);
        }

        ClassAttendance::updateOrCreate(
            [
                'class_meeting_id' => $meeting->id,
                'student_id' => $student->id,
            ],
            [
                'status' => 'hadir',
                'method' => 'qr_scan',
                'scanned_at' => now(),
                'notes' => 'Presensi mandiri via scan barcode/QR',
            ]
        );

        return back()->with('success', 'Presensi Pertemuan '.$meeting->meeting_number.' berhasil tercatat via Barcode Scan!');
    }

    /**
     * Save personal biodata for the authenticated user (and sync Student record if applicable).
     */
    public function updateBiodata(Request $request): RedirectResponse
    {
        $user = $request->user();
        $activeRole = $request->session()->get('active_role') ?: $user->role;

        if (! in_array($activeRole, [User::ROLE_TU, User::ROLE_ADMIN_SIAKAD, User::ROLE_AKADEMIK, User::ROLE_SUPERADMIN, 'admin'], true)) {
            abort(403, 'Perubahan biodata hanya dapat dilakukan oleh Tata Usaha (TU), Admin, atau Super Admin.');
        }

        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'jenisKelamin' => ['nullable', 'string', 'max:30'],
            'agama' => ['nullable', 'string', 'max:30'],
            'tempatLahir' => ['nullable', 'string', 'max:100'],
            'tanggalLahir' => ['nullable', 'date'],
            'fakultas' => ['nullable', 'string', 'max:150'],
            'prodi' => ['nullable', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'longitude' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'string', 'max:50'],
            'provinsi' => ['nullable', 'string', 'max:100'],
            'kabupaten' => ['nullable', 'string', 'max:100'],
            'kecamatan' => ['nullable', 'string', 'max:100'],
            'desa' => ['nullable', 'string', 'max:100'],
            'namaAyah' => ['nullable', 'string', 'max:150'],
            'namaIbu' => ['nullable', 'string', 'max:150'],
            'pekerjaanAyah' => ['nullable', 'string', 'max:100'],
            'pekerjaanIbu' => ['nullable', 'string', 'max:100'],
            'alamatOrtu' => ['nullable', 'string', 'max:1000'],
            'penghasilanAyah' => ['nullable', 'string', 'max:100'],
            'penghasilanIbu' => ['nullable', 'string', 'max:100'],
            'noHpOrtu' => ['nullable', 'string', 'max:50'],
            'namaSekolah' => ['nullable', 'string', 'max:150'],
            'telponSekolah' => ['nullable', 'string', 'max:50'],
            'alamatSekolah' => ['nullable', 'string', 'max:1000'],
        ]);

        $user->update([
            'name' => ($data['nama'] ?? null) ?: $user->name,
            'phone' => $data['phone'] ?? $user->phone,
            'gender' => $data['jenisKelamin'] ?? null,
            'religion' => $data['agama'] ?? null,
            'birth_place' => $data['tempatLahir'] ?? null,
            'birth_date' => $data['tanggalLahir'] ?? null,
            'faculty' => $data['fakultas'] ?? null,
            'department' => $data['prodi'] ?? null,
            'address' => $data['alamat'] ?? null,
            'longitude' => $data['longitude'] ?? null,
            'latitude' => $data['latitude'] ?? null,
            'province' => $data['provinsi'] ?? null,
            'regency' => $data['kabupaten'] ?? null,
            'district' => $data['kecamatan'] ?? null,
            'village' => $data['desa'] ?? null,
            'father_name' => $data['namaAyah'] ?? null,
            'mother_name' => $data['namaIbu'] ?? null,
            'father_job' => $data['pekerjaanAyah'] ?? null,
            'mother_job' => $data['pekerjaanIbu'] ?? null,
            'parent_address' => $data['alamatOrtu'] ?? null,
            'parent_income_father' => $data['penghasilanAyah'] ?? null,
            'parent_income_mother' => $data['penghasilanIbu'] ?? null,
            'parent_phone' => $data['noHpOrtu'] ?? null,
            'school_name' => $data['namaSekolah'] ?? null,
            'school_phone' => $data['telponSekolah'] ?? null,
            'school_address' => $data['alamatSekolah'] ?? null,
        ]);

        $student = Student::where('npm', $user->username)->orWhere('email', $user->email)->first();
        if ($student) {
            $student->update([
                'name' => $user->name,
                'faculty' => $user->faculty ?: $student->faculty,
                'department' => $user->department ?: $student->department,
                'phone' => $user->phone ?: $student->phone,
            ]);
        }

        return back()->with('success', 'Data Biodata berhasil diperbarui dan disimpan.');
    }

    /**
     * Upload or replace profile photo for the authenticated user.
     */
    public function updatePhoto(Request $request): RedirectResponse
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $user = $request->user();

        if ($user->photo_path && Storage::disk('public')->exists($user->photo_path)) {
            Storage::disk('public')->delete($user->photo_path);
        }

        $path = $request->file('photo')->store('profile-photos', 'public');
        $user->update(['photo_path' => $path]);

        return back()->with('success', 'Foto profil berhasil diperbarui.');
    }
}
