<?php

namespace App\Http\Middleware;

use App\Models\AcademicPeriod;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        $user = $request->user();
        $activeRole = $user ? (($request->hasSession() ? $request->session()->get('active_role') : null) ?: $user->role) : null;
        $impersonatorId = $request->hasSession() ? $request->session()->get('impersonator_id') : null;
        $studentRecord = $user
            ? Student::with('advisor')->where('npm', $user->username)->orWhere('email', $user->email)->first()
            : null;

        return [
            ...parent::share($request),
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'email' => $user->email,
                    'role' => $activeRole,
                    'primary_role' => $user->role,
                    'role_label' => User::labelForRole($activeRole),
                    'available_roles' => $user->available_roles,
                    'scope_level' => $user->scope_level ?? 'global',
                    'scope_faculty' => $user->scope_faculty,
                    'scope_department' => $user->scope_department,
                    'scope_label' => $user->scope_label,
                    'is_impersonating' => (bool) $impersonatorId,
                ] : null,
                'profile' => $user ? [
                    'npm' => $studentRecord?->npm ?? $user->username,
                    'name' => $user->name ?: ($studentRecord?->name ?? $user->username),
                    'email' => $user->email ?? $studentRecord?->email,
                    'phone' => $user->phone ?? $studentRecord?->phone,
                    'gender' => $user->gender,
                    'religion' => $user->religion,
                    'birth_place' => $user->birth_place,
                    'birth_date' => $user->birth_date?->format('Y-m-d'),
                    'faculty' => $user->faculty ?? $studentRecord?->faculty ?? 'UNIVERSITAS KEBANGSAAN REPUBLIK INDONESIA',
                    'major' => $user->department ?? $studentRecord?->department ?? User::labelForRole($activeRole),
                    'entry_year' => $user->entry_year ?? $studentRecord?->entry_year,
                    'semester' => ($user->semester ?? $studentRecord?->semester) ? 'Semester '.($user->semester ?? $studentRecord?->semester) : 'Aktif',
                    'group' => ($user->entry_year ?? $studentRecord?->entry_year) ? 'Angkatan '.($user->entry_year ?? $studentRecord?->entry_year) : User::labelForRole($activeRole),
                    'dosen_wali' => $studentRecord?->advisor?->name ?? '-',
                    'address' => $user->address,
                    'longitude' => $user->longitude,
                    'latitude' => $user->latitude,
                    'province' => $user->province,
                    'regency' => $user->regency,
                    'district' => $user->district,
                    'village' => $user->village,
                    'father_name' => $user->father_name,
                    'mother_name' => $user->mother_name,
                    'father_job' => $user->father_job,
                    'mother_job' => $user->mother_job,
                    'parent_address' => $user->parent_address,
                    'parent_income_father' => $user->parent_income_father,
                    'parent_income_mother' => $user->parent_income_mother,
                    'parent_phone' => $user->parent_phone,
                    'school_name' => $user->school_name,
                    'school_phone' => $user->school_phone,
                    'school_address' => $user->school_address,
                    'photo' => $user->photo_path ? '/storage/'.ltrim($user->photo_path, '/') : '/images/default-avatar.svg',
                ] : null,
            ],
            'academicPeriod' => fn () => AcademicPeriod::current(),
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
        ];
    }
}
