<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CourseClass;
use App\Models\Student;
use App\Models\StudyPlanItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GradeSyncApiController extends Controller
{
    /**
     * Terima transmisi sinkronisasi nilai akhir perkuliahan dari LMS UKRI ke SIAKAD.
     * POST /api/v1/grades/sync
     */
    public function sync(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'siakad_class_id' => ['required', 'string'],
            'academic_year' => ['nullable', 'string'],
            'semester' => ['nullable', 'string'],
            'grades' => ['required', 'array'],
            'grades.*.npm' => ['required', 'string'],
            'grades.*.final_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'grades.*.letter_grade' => ['nullable', 'string', 'max:5'],
        ]);

        $courseClass = CourseClass::where('siakad_class_id', $validated['siakad_class_id'])->first();

        if (! $courseClass) {
            return response()->json([
                'status' => 'error',
                'code' => 404,
                'message' => "Kelas perkuliahan '{$validated['siakad_class_id']}' tidak ditemukan di SIAKAD UKRI.",
            ], 404);
        }

        $now = now();
        $updatedCount = 0;
        $failedCount = 0;
        $details = [];

        foreach ($validated['grades'] as $gradeItem) {
            $student = Student::where('npm', $gradeItem['npm'])->first();

            if (! $student) {
                $failedCount++;

                continue;
            }

            // Cari StudyPlanItem yang aktif untuk mahasiswa di kelas ini
            $planItem = StudyPlanItem::where('course_class_id', $courseClass->id)
                ->whereHas('studyPlan', fn ($q) => $q->where('student_id', $student->id))
                ->first();

            if ($planItem) {
                $score = (float) $gradeItem['final_score'];

                // Tentukan grade letter jika tidak disertakan
                $letter = $gradeItem['letter_grade'] ?? match (true) {
                    $score >= 85 => 'A',
                    $score >= 80 => 'A-',
                    $score >= 75 => 'B+',
                    $score >= 70 => 'B',
                    $score >= 65 => 'B-',
                    $score >= 60 => 'C+',
                    $score >= 55 => 'C',
                    $score >= 40 => 'D',
                    default => 'E',
                };

                $planItem->update([
                    'final_score' => $score,
                    'grade_letter' => $letter,
                    'lms_synced_at' => $now,
                ]);

                $updatedCount++;
                $details[] = [
                    'npm' => $student->npm,
                    'name' => $student->name,
                    'final_score' => $score,
                    'grade_letter' => $letter,
                    'status' => 'synced',
                ];
            } else {
                $failedCount++;
            }
        }

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => "Sinkronisasi nilai dari LMS UKRI berhasil diproses ke SIAKAD. Total {$updatedCount} nilai mahasiswa diperbarui.",
            'meta' => [
                'siakad_class_id' => $courseClass->siakad_class_id,
                'course_name' => $courseClass->course->name,
                'total_sent' => count($validated['grades']),
                'total_updated' => $updatedCount,
                'total_failed' => $failedCount,
                'synced_at' => $now->toIso8601String(),
            ],
            'results' => $details,
        ]);
    }
}
