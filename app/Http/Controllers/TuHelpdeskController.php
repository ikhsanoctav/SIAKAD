<?php

namespace App\Http\Controllers;

use App\Models\HelpdeskTicket;
use App\Models\LetterRequest;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class TuHelpdeskController extends Controller
{
    /**
     * Mahasiswa mengajukan surat layanan Tata Usaha.
     */
    public function submitLetterRequest(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'letter_type' => ['required', 'string', 'max:100'],
            'purpose' => ['required', 'string', 'min:5'],
        ]);

        $user = $request->user();
        $student = Student::where('email', $user->email)->orWhere('npm', $user->username)->first()
            ?? Student::firstOrFail();

        $letter = LetterRequest::create([
            'student_id' => $student->id,
            'letter_type' => $data['letter_type'],
            'purpose' => $data['purpose'],
            'status' => 'submitted',
        ]);

        AuditLogService::record(
            $request,
            'mahasiswa.letter_requested',
            'LetterRequest',
            $letter->id,
            "Pengajuan {$data['letter_type']}"
        );

        return back()->with('success', 'Permohonan surat berhasil dikirim ke Tata Usaha.');
    }

    /**
     * Tata Usaha memverifikasi & menerbitkan surat dengan nomor otomatis + QR verifikasi.
     */
    public function issueLetter(Request $request, LetterRequest $letter): RedirectResponse
    {
        $student = $letter->student;
        if ($student && ! $request->user()->canAccessScope($student->department, $student->faculty)) {
            abort(403, 'Akses Ditolak: Surat mahasiswa berada di luar lingkup fakultas/prodi akun Tata Usaha Anda.');
        }

        $letterNumber = $letter->letter_number ?: 'SRT/UKRI/'.now()->format('Y/m').'/'.str_pad((string) $letter->id, 4, '0', STR_PAD_LEFT);
        $qrCode = $letter->qr_verification_code ?: 'QR-SRT-'.strtoupper(Str::random(10));

        $old = ['status' => $letter->status];

        $letter->update([
            'status' => 'issued',
            'letter_number' => $letterNumber,
            'qr_verification_code' => $qrCode,
            'issued_by' => $request->user()->id,
            'issued_at' => now(),
            'notes' => $request->input('notes', 'Diterbitkan resmi oleh Tata Usaha.'),
        ]);

        AuditLogService::record(
            $request,
            'tu.letter_issued',
            'LetterRequest',
            $letter->id,
            "Penerbitan surat resmi nomor {$letterNumber}",
            $old,
            ['status' => 'issued', 'letter_number' => $letterNumber, 'qr_verification_code' => $qrCode]
        );

        return back()->with('success', "Surat diterbitkan dengan nomor otomatis: {$letterNumber}");
    }

    /**
     * Pengguna mengirim tiket bantuan ke Admin SIAKAD.
     */
    public function storeTicket(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'category' => ['required', 'string', 'max:50'],
            'subject' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:5'],
            'priority' => ['nullable', 'string', 'in:low,medium,high'],
        ]);

        $ticketNumber = 'TKT-'.now()->format('Y').'-'.strtoupper(Str::random(4));

        $ticket = HelpdeskTicket::create([
            'user_id' => $request->user()->id,
            'ticket_number' => $ticketNumber,
            'category' => $data['category'],
            'subject' => $data['subject'],
            'description' => $data['description'],
            'priority' => $data['priority'] ?? 'medium',
            'status' => 'open',
            'assigned_to_role' => 'admin_siakad',
        ]);

        return back()->with('success', "Tiket helpdesk {$ticket->ticket_number} berhasil dibuat.");
    }

    /**
     * Admin SIAKAD menindaklanjuti atau mengeskalasi tiket ke Superadmin.
     */
    public function updateTicket(Request $request, HelpdeskTicket $ticket): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:in_progress,escalated_superadmin,resolved'],
            'resolution_notes' => ['nullable', 'string'],
        ]);

        $old = ['status' => $ticket->status, 'assigned_to_role' => $ticket->assigned_to_role];

        $ticket->update([
            'status' => $data['status'],
            'assigned_to_role' => $data['status'] === 'escalated_superadmin' ? 'superadmin' : $ticket->assigned_to_role,
            'resolution_notes' => $data['resolution_notes'] ?? $ticket->resolution_notes,
        ]);

        AuditLogService::record(
            $request,
            'admin_siakad.ticket_updated',
            'HelpdeskTicket',
            $ticket->id,
            $data['resolution_notes'] ?? "Status tiket diubah menjadi {$data['status']}",
            $old,
            ['status' => $ticket->status, 'assigned_to_role' => $ticket->assigned_to_role]
        );

        return back()->with('success', "Tiket {$ticket->ticket_number} diperbarui ({$data['status']}).");
    }

    /**
     * Tata Usaha memperbarui nilai mahasiswa sesuai lingkup akunnya (alasan wajib + tercatat Audit Log).
     */
    public function updateGrade(Request $request, StudentGrade $grade): RedirectResponse
    {
        $data = $request->validate([
            'final_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $studyPlanItem = $grade->studyPlanItem()->with(['studyPlan.student', 'courseClass.course'])->firstOrFail();
        $student = $studyPlanItem->studyPlan?->student;

        if ($student && ! $request->user()->canAccessScope($student->department, $student->faculty)) {
            abort(403, 'Akses Ditolak: Nilai mahasiswa berada di luar lingkup prodi/fakultas akun Tata Usaha Anda.');
        }

        $oldValues = [
            'final_score' => $grade->final_score,
            'grade_letter' => $grade->grade_letter,
            'grade_point' => $grade->grade_point,
        ];

        $converted = StudentGrade::convertScore((float) $data['final_score']);

        $grade->update([
            'final_score' => $data['final_score'],
            'grade_letter' => $converted['letter'],
            'grade_point' => $converted['point'],
        ]);

        $studyPlanItem->update([
            'final_score' => $data['final_score'],
            'grade_letter' => $converted['letter'],
        ]);

        AuditLogService::record(
            $request,
            'tu.grade_updated',
            'StudentGrade',
            $grade->id,
            $data['reason'],
            $oldValues,
            [
                'final_score' => $grade->final_score,
                'grade_letter' => $grade->grade_letter,
                'student_npm' => $student?->npm,
                'department' => $student?->department,
            ]
        );

        return back()->with('success', "Nilai {$student?->name} berhasil diperbarui ({$converted['letter']}) dan tercatat di Audit Log.");
    }

    /**
     * Tata Usaha mengekspor nilai mahasiswa ke CSV/Excel sesuai lingkup akunnya.
     */
    public function exportGradesCsv(Request $request): Response
    {
        $user = $request->user();
        $grades = StudentGrade::with(['studyPlanItem.studyPlan.student', 'studyPlanItem.courseClass.course'])
            ->get()
            ->filter(function (StudentGrade $g) use ($user) {
                $st = $g->studyPlanItem?->studyPlan?->student;

                return $st && $user->canAccessScope($st->department, $st->faculty);
            });

        $lines = ['NPM,Nama Mahasiswa,Program Studi,Kode MK,Mata Kuliah,Kelas,Nilai Akhir,Huruf Mutu,Bobot'];
        foreach ($grades as $g) {
            $st = $g->studyPlanItem->studyPlan->student;
            $cls = $g->studyPlanItem->courseClass;
            $lines[] = implode(',', [
                $st->npm,
                '"'.str_replace('"', '""', $st->name).'"',
                '"'.str_replace('"', '""', $st->department).'"',
                $cls?->course?->code ?? '',
                '"'.str_replace('"', '""', $cls?->course?->name ?? '').'"',
                $cls?->class_code ?? '',
                $g->final_score,
                $g->grade_letter,
                $g->grade_point,
            ]);
        }

        AuditLogService::record(
            $request,
            'tu.grades_exported',
            'StudentGrade',
            null,
            'Ekspor nilai sesuai lingkup akun: '.$user->scope_label,
            null,
            ['total_rows' => $grades->count()]
        );

        return response(implode("\n", $lines), 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="ekspor-nilai-tu-'.now()->format('Ymd-His').'.csv"',
        ]);
    }
}
