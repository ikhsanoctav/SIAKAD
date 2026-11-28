<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\ClassAttendance;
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
