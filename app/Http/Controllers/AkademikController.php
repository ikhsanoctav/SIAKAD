<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\ClassAttendance;
use App\Models\ClassMeeting;
use App\Models\CourseClass;
use App\Models\StudentGrade;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AkademikController extends Controller
{
    /**
     * Toggle Academic Period settings (KRS Open, Revision Open, Grading Open).
     */
    public function togglePeriod(Request $request, AcademicPeriod $period): RedirectResponse
    {
        $data = $request->validate([
            'field' => ['required', 'string', 'in:is_krs_open,is_krs_revision_open,is_grading_open'],
        ]);

        $field = $data['field'];
        $oldVal = (bool) $period->{$field};
        $period->update([$field => ! $oldVal]);

        AuditLogService::record(
            $request,
            'akademik.period_toggled',
            'AcademicPeriod',
            $period->id,
            "Pengubahan status {$field} periode {$period->academic_year} {$period->semester_type}",
            [$field => $oldVal],
            [$field => ! $oldVal]
        );

        return back()->with('success', "Status {$field} berhasil diperbarui.");
    }

    /**
     * Koreksi Presensi oleh Admin Akademik (Alasan wajib & tercatat di audit log before/after).
     */
    public function correctAttendance(Request $request, ClassAttendance $attendance): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'string', 'in:hadir,sakit,izin,alpa'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $oldValues = [
            'status' => $attendance->status,
            'notes' => $attendance->notes,
        ];

        $attendance->update([
            'status' => $data['status'],
            'notes' => 'Koreksi BAAK: '.$data['reason'],
        ]);

        AuditLogService::record(
            $request,
            'akademik.attendance_correction',
            'ClassAttendance',
            $attendance->id,
            $data['reason'],
            $oldValues,
            ['status' => $attendance->status, 'notes' => $attendance->notes]
        );

        return back()->with('success', 'Koreksi presensi mahasiswa berhasil disimpan dan dicatat di Audit Log.');
    }

    /**
     * Tambah atau perbarui presensi mahasiswa pada pertemuan tertentu (untuk absensi yang belum tercatat / keliru).
     */
    public function upsertMeetingAttendance(Request $request, ClassMeeting $meeting): RedirectResponse
    {
        $data = $request->validate([
            'student_id' => ['required', 'integer', 'exists:students,id'],
            'status' => ['required', 'string', 'in:hadir,sakit,izin,alpa'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $existing = ClassAttendance::where('class_meeting_id', $meeting->id)
            ->where('student_id', $data['student_id'])
            ->first();

        $oldValues = $existing ? $existing->only(['status', 'notes']) : null;

        $attendance = ClassAttendance::updateOrCreate(
            [
                'class_meeting_id' => $meeting->id,
                'student_id' => $data['student_id'],
            ],
            [
                'status' => $data['status'],
                'method' => 'manual_correction',
                'notes' => 'Koreksi Admin: '.$data['reason'],
                'scanned_at' => $data['status'] === 'hadir' ? now() : null,
            ]
        );

        AuditLogService::record(
            $request,
            'akademik.attendance_upserted',
            'ClassAttendance',
            $attendance->id,
            $data['reason'],
            $oldValues,
            ['class_meeting_id' => $meeting->id, 'student_id' => $data['student_id'], 'status' => $attendance->status]
        );

        return back()->with('success', 'Presensi mahasiswa berhasil ditambahkan/diperbarui dan dicatat di Audit Log.');
    }

    /**
     * Pindahkan presensi mahasiswa ke kelas/pertemuan yang benar (jika tercatat di kelas yang keliru).
     */
    public function moveAttendance(Request $request, ClassAttendance $attendance): RedirectResponse
    {
        $data = $request->validate([
            'target_meeting_id' => ['required', 'integer', 'exists:class_meetings,id'],
            'status' => ['nullable', 'string', 'in:hadir,sakit,izin,alpa'],
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $targetMeeting = ClassMeeting::with('courseClass')->findOrFail($data['target_meeting_id']);
        $oldValues = [
            'class_meeting_id' => $attendance->class_meeting_id,
            'course_class_id' => $attendance->meeting?->course_class_id,
            'status' => $attendance->status,
            'notes' => $attendance->notes,
        ];

        $newStatus = $data['status'] ?? $attendance->status;
        $notes = 'Pindah Kelas/Pertemuan: '.$data['reason'];

        $duplicateTarget = ClassAttendance::where('class_meeting_id', $targetMeeting->id)
            ->where('student_id', $attendance->student_id)
            ->where('id', '!=', $attendance->id)
            ->first();

        if ($duplicateTarget) {
            $duplicateTarget->update([
                'status' => $newStatus,
                'notes' => $notes,
            ]);
            $targetId = $duplicateTarget->id;
            $attendance->delete();
        } else {
            $attendance->update([
                'class_meeting_id' => $targetMeeting->id,
                'status' => $newStatus,
                'notes' => $notes,
            ]);
            $targetId = $attendance->id;
        }

        AuditLogService::record(
            $request,
            'akademik.attendance_moved',
            'ClassAttendance',
            $targetId,
            $data['reason'],
            $oldValues,
            [
                'class_meeting_id' => $targetMeeting->id,
                'course_class_id' => $targetMeeting->course_class_id,
                'status' => $newStatus,
            ]
        );

        return back()->with('success', 'Presensi mahasiswa berhasil dipindahkan ke kelas/pertemuan tujuan.');
    }

    /**
     * Hapus catatan presensi yang keliru dari kelas/pertemuan.
     */
    public function deleteAttendance(Request $request, ClassAttendance $attendance): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:500'],
        ]);

        $oldValues = $attendance->only(['id', 'class_meeting_id', 'student_id', 'status', 'notes']);
        $attendanceId = $attendance->id;
        $attendance->delete();

        AuditLogService::record(
            $request,
            'akademik.attendance_deleted',
            'ClassAttendance',
            $attendanceId,
            $data['reason'],
            $oldValues,
            null
        );

        return back()->with('success', 'Catatan presensi yang keliru berhasil dihapus dan dicatat di Audit Log.');
    }

    /**
     * Validasi dan penguncian nilai akhir kelas oleh Admin Akademik.
     */
    public function lockClassGrades(Request $request, CourseClass $courseClass): RedirectResponse
    {
        $itemIds = $courseClass->studyPlanItems()->pluck('id');
        $updated = StudentGrade::whereIn('study_plan_item_id', $itemIds)
            ->update([
                'is_locked_by_akademik' => true,
                'locked_at' => now(),
            ]);

        AuditLogService::record(
            $request,
            'akademik.grades_locked',
            'CourseClass',
            $courseClass->id,
            "Validasi dan penguncian nilai akhir kelas {$courseClass->siakad_class_id}",
            ['is_locked_by_akademik' => false],
            ['is_locked_by_akademik' => true, 'affected_records' => $updated]
        );

        return back()->with('success', "Nilai kelas {$courseClass->siakad_class_id} berhasil divalidasi & dikunci.");
    }
}
