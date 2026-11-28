<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CourseClass;
use App\Models\Lecturer;
use App\Models\Student;
use App\Models\StudyPlan;
use Illuminate\Http\JsonResponse;

class HealthApiController extends Controller
{
    /**
     * Status API Gateway SIAKAD UKRI.
     * GET /api/v1/health
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'service' => 'SIAKAD UKRI REST API Gateway',
            'version' => 'v2.4.0',
            'university' => 'Universitas Kebangsaan Republik Indonesia (UKRI)',
            'timestamp' => now()->toIso8601String(),
            'database' => [
                'connection' => config('database.default'),
                'status' => 'connected',
            ],
            'summary' => [
                'total_lecturers' => Lecturer::count(),
                'total_students' => Student::count(),
                'total_classes' => CourseClass::count(),
                'approved_study_plans' => StudyPlan::where('status', 'approved')->count(),
            ],
            'documentation' => url('/api-docs'),
        ]);
    }
}
