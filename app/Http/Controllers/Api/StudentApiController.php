<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class StudentApiController extends Controller
{
    /**
     * Tampilkan seluruh data master mahasiswa SIAKAD untuk disinkronkan ke LMS UKRI.
     * GET /api/v1/students
     */
    public function index(Request $request): JsonResponse
    {
        $students = Student::with('advisor')
            ->orderBy('npm')
            ->get()
            ->map(function (Student $student): array {
                return [
                    'id' => $student->id,
                    'npm' => $student->npm,
                    'name' => $student->name,
                    'email' => $student->email,
                    'faculty' => $student->faculty,
                    'department' => $student->department,
                    'entry_year' => $student->entry_year,
                    'semester' => $student->semester,
                    'status' => $student->status,
                    'phone' => $student->phone,
                    'advisor' => $student->advisor ? [
                        'name' => $student->advisor->name,
                        'nip' => $student->advisor->nip,
                        'email' => $student->advisor->email,
                    ] : null,
                ];
            });

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => 'Data master mahasiswa berhasil ditarik dari SIAKAD UKRI.',
            'meta' => [
                'total_students' => $students->count(),
            ],
            'data' => $students,
        ]);
    }

    /**
     * Terima & sinkronkan data mahasiswa dari LMS UKRI ke SIAKAD UKRI (Inbound Sync).
     * POST /api/v1/students/sync
     */
    public function sync(Request $request): JsonResponse
    {
        $payload = $request->validate([
            'students' => ['required', 'array', 'min:1'],
            'students.*.npm' => ['required', 'string', 'max:50'],
            'students.*.name' => ['required', 'string', 'max:255'],
            'students.*.email' => ['nullable', 'email', 'max:255'],
            'students.*.faculty' => ['nullable', 'string', 'max:255'],
            'students.*.department' => ['nullable', 'string', 'max:255'],
            'students.*.entry_year' => ['nullable', 'integer'],
            'students.*.semester' => ['nullable', 'integer'],
            'students.*.status' => ['nullable', 'string', 'max:50'],
            'students.*.phone' => ['nullable', 'string', 'max:50'],
        ]);

        $syncedCount = 0;

        foreach ($payload['students'] as $item) {
            $email = $item['email'] ?? ($item['npm'].'@mhs.ukri.ac.id');
            $faculty = $item['faculty'] ?? 'Fakultas Sains dan Terapan';
            $department = $item['department'] ?? 'Teknik Informatika';

            Student::updateOrCreate(
                ['npm' => $item['npm']],
                [
                    'name' => $item['name'],
                    'email' => $email,
                    'faculty' => $faculty,
                    'department' => $department,
                    'entry_year' => $item['entry_year'] ?? (int) date('Y'),
                    'semester' => $item['semester'] ?? 1,
                    'status' => $item['status'] ?? 'aktif',
                    'phone' => $item['phone'] ?? null,
                ]
            );

            $user = User::updateOrCreate(
                ['username' => $item['npm']],
                [
                    'name' => $item['name'],
                    'email' => $email,
                    'role' => User::ROLE_MAHASISWA,
                    'faculty' => $faculty,
                    'department' => $department,
                    'entry_year' => $item['entry_year'] ?? (int) date('Y'),
                    'password' => Hash::make('password'),
                ]
            );

            UserRole::updateOrCreate(
                ['user_id' => $user->id, 'role' => User::ROLE_MAHASISWA],
                ['is_primary' => true]
            );

            $syncedCount++;
        }

        return response()->json([
            'status' => 'success',
            'code' => 200,
            'message' => "{$syncedCount} data mahasiswa berhasil disinkronkan ke SIAKAD UKRI.",
            'synced_count' => $syncedCount,
        ]);
    }
}
