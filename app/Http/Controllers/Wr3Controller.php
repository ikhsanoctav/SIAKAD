<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\AuditLogService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class Wr3Controller extends Controller
{
    /**
     * Admin WR III: Pencarian mahasiswa berdasarkan NPM (hanya baca + tercatat di audit log).
     */
    public function searchStudentByNpm(Request $request): JsonResponse
    {
        $npm = trim((string) $request->query('npm', ''));

        if ($npm === '') {
            return response()->json(['student' => null, 'message' => 'Masukkan NPM untuk mencari.']);
        }

        $student = Student::with(['advisor', 'studyPlans.items.courseClass.course'])
            ->where('npm', 'like', "%{$npm}%")
            ->first();

        // PRD 8.10: Setiap pencarian data mahasiswa oleh Admin WR III tercatat di audit log
        AuditLogService::record(
            $request,
            'wr3.student_npm_search',
            'Student',
            $student?->id ?? $npm,
            "Pencarian data kemahasiswaan berdasarkan NPM: {$npm}",
            null,
            ['query_npm' => $npm, 'found' => (bool) $student]
        );

        return response()->json([
            'student' => $student,
        ]);
    }
}
