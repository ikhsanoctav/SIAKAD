<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CourseClass;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourseClassApiController extends Controller
{
    /**
     * Tampilkan daftar master kelas perkuliahan aktif untuk semester berjalan.
     * GET /api/v1/classes?year=2025/2026&semester=Genap
     */
    public function index(Request $request): JsonResponse
    {
        $year = $request->query('year', '2025/2026');
        $semester = $request->query('semester', 'Genap');

        $classes = CourseClass::with(['course', 'lecturer'])
            ->where('academic_year', $year)
            ->where('semester_type', $semester)
            ->get()
            ->map(function ($cls) {
                $activeCount = $cls->studyPlanItems()->where('status', 'active')->count();
                $droppedCount = $cls->studyPlanItems()->where('status', 'dropped')->count();

                return [
                    'siakad_class_id' => $cls->siakad_class_id,
                    'course_code' => $cls->course->code,
                    'course_name' => $cls->course->name,
                    'class_code' => $cls->class_code,
                    'credits' => $cls->course->credits,
                    'academic_year' => $cls->academic_year,
                    'semester_type' => $cls->semester_type,
                    'department' => $cls->course->department,
                    'lecturer' => [
                        'nip' => $cls->lecturer->nip,
                        'nidn' => $cls->lecturer->nidn,
                        'name' => $cls->lecturer->name,
                        'email' => $cls->lecturer->email,
                        'academic_title' => $cls->lecturer->academic_title,
                    ],
                    'schedule' => [
                        'day' => $cls->schedule_day,
                        'time' => $cls->schedule_time,
                        'room' => $cls->room,
                    ],
                    'quota' => $cls->quota,
                    'enrolled_active_students' => $activeCount,
                    'enrolled_dropped_students' => $droppedCount,
                ];
            });

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Daftar kelas perkuliahan aktif berhasil ditarik dari SIAKAD UKRI.',
            'meta' => [
                'academic_year' => $year,
                'semester' => $semester,
                'total_classes' => $classes->count(),
            ],
            'data' => $classes,
        ]);
    }

    /**
     * Tampilkan daftar mahasiswa yang mengambil kelas ini berdasarkan hasil perwalian/KRS resmi.
     * GET /api/v1/classes/{classId}/roster
     */
    public function roster(Request $request, string $classId): JsonResponse
    {
        $courseClass = CourseClass::with(['course', 'lecturer'])
            ->where('siakad_class_id', $classId)
            ->orWhere('id', $classId)
            ->first();

        if (! $courseClass) {
            return response()->json([
                'status' => 'error',
                'code' => 404,
                'message' => "Kelas perkuliahan dengan ID '{$classId}' tidak ditemukan di SIAKAD UKRI.",
            ], 404);
        }

        $items = $courseClass->studyPlanItems()
            ->with(['studyPlan.student', 'studyPlan.advisor'])
            ->get()
            ->map(function ($item) {
                $student = $item->studyPlan?->student;
                $advisor = $item->studyPlan?->advisor;

                return [
                    'siakad_krs_id' => $item->siakad_krs_id,
                    'student_id' => $student?->id,
                    'npm' => $student?->npm,
                    'name' => $student?->name,
                    'email' => $student?->email,
                    'faculty' => $student?->faculty,
                    'department' => $student?->department,
                    'entry_year' => $student?->entry_year,
                    'semester' => $student?->semester,
                    'status' => $item->status, // 'active' (ACC Perwalian) atau 'dropped' (Batal-Tambah)
                    'krs_approval' => [
                        'status' => $item->studyPlan?->status ?? 'approved',
                        'advisor_name' => $advisor?->name ?? 'Dosen Wali',
                        'advisor_nip' => $advisor?->nip ?? '-',
                        'approved_at' => $item->studyPlan?->approved_at?->toIso8601String(),
                    ],
                    'final_grade' => [
                        'score' => $item->final_score,
                        'letter' => $item->grade_letter,
                        'synced_at' => $item->lms_synced_at?->toIso8601String(),
                    ],
                ];
            });

        $activeRoster = $items->where('status', 'active')->values();
        $droppedRoster = $items->where('status', 'dropped')->values();

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Daftar roster mahasiswa perwalian berhasil ditarik dari SIAKAD UKRI.',
            'class_info' => [
                'siakad_class_id' => $courseClass->siakad_class_id,
                'course_code' => $courseClass->course->code,
                'course_name' => $courseClass->course->name,
                'class_code' => $courseClass->class_code,
                'lecturer_name' => $courseClass->lecturer->name,
                'schedule' => "{$courseClass->schedule_day}, {$courseClass->schedule_time} ({$courseClass->room})",
            ],
            'meta' => [
                'total_students' => $items->count(),
                'active_count' => $activeRoster->count(),
                'dropped_count' => $droppedRoster->count(),
            ],
            'roster' => $activeRoster,
            'dropped' => $droppedRoster,
        ]);
    }
}
