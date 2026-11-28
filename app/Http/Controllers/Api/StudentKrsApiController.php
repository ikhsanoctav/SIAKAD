<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudyPlan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StudentKrsApiController extends Controller
{
    /**
     * Tampilkan data Rencana Studi (KRS) mahasiswa berdasarkan NPM.
     * GET /api/v1/students/{npm}/krs?year=2025/2026&semester=Genap
     */
    public function krs(Request $request, string $npm): JsonResponse
    {
        $year = $request->query('year', '2025/2026');
        $semester = $request->query('semester', 'Genap');

        $student = Student::with(['advisor'])
            ->where('npm', $npm)
            ->first();

        if (! $student) {
            return response()->json([
                'status' => 'error',
                'code' => 404,
                'message' => "Mahasiswa dengan NPM '{$npm}' tidak ditemukan di SIAKAD UKRI.",
            ], 404);
        }

        $studyPlan = StudyPlan::with(['items.courseClass.course', 'items.courseClass.lecturer', 'advisor'])
            ->where('student_id', $student->id)
            ->where('academic_year', $year)
            ->where('semester_type', $semester)
            ->first();

        if (! $studyPlan) {
            return response()->json([
                'status' => 'error',
                'code' => 404,
                'message' => "KRS mahasiswa NPM {$npm} untuk semester {$semester} {$year} belum dibuat di SIAKAD.",
            ], 404);
        }

        $courses = $studyPlan->items->map(function ($item) {
            $cls = $item->courseClass;

            return [
                'siakad_krs_id' => $item->siakad_krs_id,
                'siakad_class_id' => $cls->siakad_class_id,
                'course_code' => $cls->course->code,
                'course_name' => $cls->course->name,
                'class_code' => $cls->class_code,
                'credits' => $cls->course->credits,
                'schedule' => "{$cls->schedule_day}, {$cls->schedule_time}",
                'room' => $cls->room,
                'lecturer_name' => $cls->lecturer->name,
                'status' => $item->status, // 'active' atau 'dropped'
                'grade' => [
                    'final_score' => $item->final_score,
                    'grade_letter' => $item->grade_letter,
                ],
            ];
        });

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Data KRS perwalian mahasiswa berhasil ditarik dari SIAKAD UKRI.',
            'student' => [
                'npm' => $student->npm,
                'name' => $student->name,
                'email' => $student->email,
                'faculty' => $student->faculty,
                'department' => $student->department,
                'semester' => $student->semester,
                'status' => $student->status,
                'academic_advisor' => [
                    'name' => $student->advisor?->name ?? 'Dosen Wali',
                    'nip' => $student->advisor?->nip ?? '-',
                    'email' => $student->advisor?->email ?? '-',
                ],
            ],
            'study_plan' => [
                'academic_year' => $studyPlan->academic_year,
                'semester_type' => $studyPlan->semester_type,
                'total_credits' => $studyPlan->total_credits,
                'perwalian_status' => $studyPlan->status, // 'approved', 'submitted', 'draft'
                'approved_at' => $studyPlan->approved_at?->toIso8601String(),
                'advisor_notes' => $studyPlan->advisor_notes,
                'enrolled_courses' => $courses,
            ],
        ]);
    }

    /**
     * Endpoint untuk approval / ACC perwalian oleh Dosen Wali.
     * POST /api/v1/perwalian/approve
     */
    public function approvePerwalian(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'npm' => ['required', 'string', 'exists:students,npm'],
            'academic_year' => ['nullable', 'string'],
            'semester_type' => ['nullable', 'string'],
            'advisor_notes' => ['nullable', 'string'],
        ]);

        $student = Student::where('npm', $validated['npm'])->firstOrFail();
        $year = $validated['academic_year'] ?? '2025/2026';
        $semester = $validated['semester_type'] ?? 'Genap';

        $studyPlan = StudyPlan::where('student_id', $student->id)
            ->where('academic_year', $year)
            ->where('semester_type', $semester)
            ->first();

        if (! $studyPlan) {
            return response()->json([
                'status' => 'error',
                'message' => 'KRS mahasiswa tidak ditemukan untuk periode tersebut.',
            ], 404);
        }

        $studyPlan->update([
            'status' => 'approved',
            'approved_at' => now(),
            'advisor_id' => $student->advisor_id,
            'advisor_notes' => $validated['advisor_notes'] ?? 'Disetujui secara resmi oleh Dosen Pembimbing Akademik.',
        ]);

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => "KRS Mahasiswa {$student->name} (NPM: {$student->npm}) berhasil di-ACC oleh Dosen Wali.",
            'data' => [
                'npm' => $student->npm,
                'name' => $student->name,
                'status' => 'approved',
                'approved_at' => $studyPlan->approved_at->toIso8601String(),
            ],
        ]);
    }
}
