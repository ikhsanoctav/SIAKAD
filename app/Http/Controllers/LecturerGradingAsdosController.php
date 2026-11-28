<?php

namespace App\Http\Controllers;

use App\Models\AssistantAssignment;
use App\Models\CourseClass;
use App\Models\StudentGrade;
use App\Models\StudyPlanItem;
use App\Models\User;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LecturerGradingAsdosController extends Controller
{
    /**
     * Dosen menugaskan Asisten Dosen (dari mahasiswa/alumni dengan akun yang sama) ke kelasnya.
     */
    public function assignAsdos(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id'],
            'course_class_id' => ['required', 'exists:course_classes,id'],
            'can_attendance' => ['boolean'],
            'can_draft_grade' => ['boolean'],
            'can_upload_material' => ['boolean'],
        ]);

        $courseClass = CourseClass::findOrFail($data['course_class_id']);

        $assignment = AssistantAssignment::updateOrCreate(
            [
                'user_id' => $data['user_id'],
                'course_class_id' => $courseClass->id,
                'academic_year' => $courseClass->academic_year,
                'semester_type' => $courseClass->semester_type,
            ],
            [
                'assigned_by_lecturer_id' => $courseClass->lecturer_id,
                'can_attendance' => $data['can_attendance'] ?? true,
                'can_draft_grade' => $data['can_draft_grade'] ?? true,
                'can_upload_material' => $data['can_upload_material'] ?? false,
                'status' => 'active',
                'assigned_at' => now(),
                'ended_at' => null,
            ]
        );

        $asdosUser = User::find($data['user_id']);

        AuditLogService::record(
            $request,
            'dosen.asdos_assigned',
            'AssistantAssignment',
            $assignment->id,
            "Penugasan Asisten Dosen {$asdosUser?->name} ke kelas {$courseClass->siakad_class_id}",
            null,
            ['user_id' => $data['user_id'], 'course_class_id' => $courseClass->id]
        );

        return back()->with('success', "Asisten Dosen berhasil ditugaskan ke kelas {$courseClass->siakad_class_id}.");
    }

    /**
     * Dosen / Admin Akademik mencabut penugasan Asisten Dosen.
     */
    public function revokeAsdos(Request $request, AssistantAssignment $assignment): RedirectResponse
    {
        $old = ['status' => $assignment->status];

        $assignment->update([
            'status' => 'revoked',
            'ended_at' => now(),
        ]);

        AuditLogService::record(
            $request,
            'dosen.asdos_revoked',
            'AssistantAssignment',
            $assignment->id,
            'Pencabutan penugasan Asisten Dosen',
            $old,
            ['status' => 'revoked']
        );

        return back()->with('success', 'Penugasan Asisten Dosen telah diakhiri.');
    }

    /**
     * Simpan nilai draft (Asdos / Dosen) atau finalisasi nilai (Dosen saja).
     */
    public function saveClassGrades(Request $request, CourseClass $courseClass): RedirectResponse
    {
        $data = $request->validate([
            'grades' => ['required', 'array'],
            'grades.*.study_plan_item_id' => ['required', 'exists:study_plan_items,id'],
            'grades.*.task_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'grades.*.practicum_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'grades.*.uts_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'grades.*.uas_score' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'finalize' => ['boolean'],
        ]);

        $activeRole = $request->session()->get('active_role') ?: $request->user()->role;
        $isAsdosOnly = in_array($activeRole, ['asisten_dosen', 'asdos'], true);
        $finalize = ! $isAsdosOnly && ($data['finalize'] ?? false);

        foreach ($data['grades'] as $row) {
            $existing = StudentGrade::where('study_plan_item_id', $row['study_plan_item_id'])->first();
            if ($existing && $existing->is_locked_by_akademik && $activeRole !== 'superadmin') {
                continue; // Nilai terkunci tidak dapat diubah kecuali oleh Superadmin override
            }

            $task = (float) ($row['task_score'] ?? 0);
            $prac = (float) ($row['practicum_score'] ?? 0);
            $uts = (float) ($row['uts_score'] ?? 0);
            $uas = (float) ($row['uas_score'] ?? 0);

            // Bobot default: Tugas 20%, Praktikum 15%, UTS 30%, UAS 35%
            $finalScore = round(($task * 0.20) + ($prac * 0.15) + ($uts * 0.30) + ($uas * 0.35), 2);
            $converted = StudentGrade::convertScore($finalScore);

            StudentGrade::updateOrCreate(
                ['study_plan_item_id' => $row['study_plan_item_id']],
                [
                    'task_score' => $task,
                    'practicum_score' => $prac,
                    'uts_score' => $uts,
                    'uas_score' => $uas,
                    'final_score' => $finalScore,
                    'grade_letter' => $converted['letter'],
                    'grade_point' => $converted['point'],
                    'is_draft_by_asdos' => $isAsdosOnly ? true : ($existing->is_draft_by_asdos ?? false),
                    'is_finalized_by_lecturer' => $finalize ? true : ($existing->is_finalized_by_lecturer ?? false),
                    'finalized_at' => $finalize ? now() : ($existing->finalized_at ?? null),
                ]
            );

            if ($finalize) {
                StudyPlanItem::where('id', $row['study_plan_item_id'])->update([
                    'final_score' => $finalScore,
                    'grade_letter' => $converted['letter'],
                ]);
            }
        }

        AuditLogService::record(
            $request,
            $finalize ? 'dosen.grades_finalized' : 'grading.draft_saved',
            'CourseClass',
            $courseClass->id,
            $finalize ? "Finalisasi nilai kelas {$courseClass->siakad_class_id}" : "Penyimpanan nilai draft kelas {$courseClass->siakad_class_id}"
        );

        return back()->with('success', $finalize
            ? "Nilai akhir kelas {$courseClass->siakad_class_id} berhasil difinalisasi dan diajukan ke Admin Akademik."
            : 'Nilai draft berhasil disimpan.');
    }
}
