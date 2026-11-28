<?php

namespace App\Http\Controllers;

use App\Models\AcademicPeriod;
use App\Models\Student;
use App\Models\StudentGrade;
use App\Models\StudyPlan;
use App\Models\User;
use App\Models\UserRole;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SuperadminController extends Controller
{
    /**
     * Create a new user account (Only Superadmin / UPT IT per PRD).
     */
    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate(array_merge([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', 'string'],
            'scope_level' => ['nullable', 'string', 'in:global,faculty,department'],
            'scope_faculty' => ['nullable', 'string', 'max:255'],
            'scope_department' => ['nullable', 'string', 'max:255'],
            'extra_roles' => ['nullable', 'array'],
            'password' => ['required', 'string', 'min:6'],
        ], $this->biodataValidationRules()));

        $user = User::create(array_merge([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'is_active' => true,
            'scope_level' => $data['scope_level'] ?? 'global',
            'scope_faculty' => $data['scope_faculty'] ?? null,
            'scope_department' => $data['scope_department'] ?? null,
            'password' => Hash::make($data['password']),
        ], $this->extractBiodata($data)));

        UserRole::updateOrCreate(
            ['user_id' => $user->id, 'role' => $data['role']],
            ['is_primary' => true]
        );

        foreach ($data['extra_roles'] ?? [] as $extraRole) {
            UserRole::updateOrCreate(
                ['user_id' => $user->id, 'role' => $extraRole],
                ['is_primary' => false]
            );
        }

        $this->syncStudentProfile($user);

        AuditLogService::record(
            $request,
            'superadmin.user_created',
            'User',
            $user->id,
            'Pembuatan akun baru & biodata oleh Superadmin (UPT IT)',
            null,
            ['username' => $user->username, 'role' => $user->role, 'extra_roles' => $data['extra_roles'] ?? []]
        );

        return back()->with('success', "Akun {$user->name} ({$user->username}) beserta biodata berhasil dibuat.");
    }

    /**
     * Update existing user account and complete biodata (Superadmin only).
     */
    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate(array_merge([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:100', 'unique:users,username,'.$user->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'role' => ['required', 'string'],
            'scope_level' => ['nullable', 'string', 'in:global,faculty,department'],
            'scope_faculty' => ['nullable', 'string', 'max:255'],
            'scope_department' => ['nullable', 'string', 'max:255'],
            'password' => ['nullable', 'string', 'min:6'],
        ], $this->biodataValidationRules()));

        $old = ['name' => $user->name, 'username' => $user->username, 'role' => $user->role];

        $payload = array_merge([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'role' => $data['role'],
            'scope_level' => $data['scope_level'] ?? 'global',
            'scope_faculty' => $data['scope_faculty'] ?? null,
            'scope_department' => $data['scope_department'] ?? null,
        ], $this->extractBiodata($data));

        if (! empty($data['password'])) {
            $payload['password'] = Hash::make($data['password']);
        }

        $user->update($payload);

        UserRole::updateOrCreate(
            ['user_id' => $user->id, 'role' => $data['role']],
            ['is_primary' => true]
        );

        $this->syncStudentProfile($user);

        AuditLogService::record(
            $request,
            'superadmin.user_updated',
            'User',
            $user->id,
            'Pembaruan data akun & biodata oleh Superadmin (UPT IT)',
            $old,
            ['name' => $user->name, 'username' => $user->username, 'role' => $user->role]
        );

        return back()->with('success', "Data akun & biodata {$user->name} berhasil diperbarui.");
    }

    /**
     * Shared validation rules for biodata fields.
     *
     * @return array<string, array<int, string>>
     */
    private function biodataValidationRules(): array
    {
        return [
            'phone' => ['nullable', 'string', 'max:50'],
            'gender' => ['nullable', 'string', 'max:30'],
            'religion' => ['nullable', 'string', 'max:30'],
            'birth_place' => ['nullable', 'string', 'max:100'],
            'birth_date' => ['nullable', 'date'],
            'faculty' => ['nullable', 'string', 'max:150'],
            'department' => ['nullable', 'string', 'max:150'],
            'entry_year' => ['nullable', 'integer', 'min:1990', 'max:2100'],
            'semester' => ['nullable', 'integer', 'min:1', 'max:16'],
            'address' => ['nullable', 'string', 'max:1000'],
            'longitude' => ['nullable', 'string', 'max:50'],
            'latitude' => ['nullable', 'string', 'max:50'],
            'province' => ['nullable', 'string', 'max:100'],
            'regency' => ['nullable', 'string', 'max:100'],
            'district' => ['nullable', 'string', 'max:100'],
            'village' => ['nullable', 'string', 'max:100'],
            'father_name' => ['nullable', 'string', 'max:150'],
            'mother_name' => ['nullable', 'string', 'max:150'],
            'father_job' => ['nullable', 'string', 'max:100'],
            'mother_job' => ['nullable', 'string', 'max:100'],
            'parent_address' => ['nullable', 'string', 'max:1000'],
            'parent_income_father' => ['nullable', 'string', 'max:100'],
            'parent_income_mother' => ['nullable', 'string', 'max:100'],
            'parent_phone' => ['nullable', 'string', 'max:50'],
            'school_name' => ['nullable', 'string', 'max:150'],
            'school_phone' => ['nullable', 'string', 'max:50'],
            'school_address' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Extract biodata fields from validated request data.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    private function extractBiodata(array $data): array
    {
        $fields = array_keys($this->biodataValidationRules());
        $result = [];

        foreach ($fields as $field) {
            $result[$field] = $data[$field] ?? null;
        }

        return $result;
    }

    /**
     * Keep Student record synchronized when user is a mahasiswa or already has a Student record.
     */
    private function syncStudentProfile(User $user): void
    {
        $existingStudent = Student::where('npm', $user->username)->orWhere('email', $user->email)->first();

        if ($user->role !== User::ROLE_MAHASISWA && ! $existingStudent) {
            return;
        }

        Student::updateOrCreate(
            ['npm' => $user->username],
            [
                'name' => $user->name,
                'email' => $user->email,
                'faculty' => $user->faculty ?: ($existingStudent?->faculty ?? 'FAKULTAS ILMU KOMPUTER DAN SISTEM INFORMASI'),
                'department' => $user->department ?: ($existingStudent?->department ?? 'SISTEM INFORMASI'),
                'entry_year' => $user->entry_year ?: ($existingStudent?->entry_year ?? (int) date('Y')),
                'semester' => $user->semester ?: ($existingStudent?->semester ?? 1),
                'status' => $user->is_active ? 'active' : 'inactive',
                'phone' => $user->phone ?? $existingStudent?->phone,
            ]
        );
    }

    /**
     * Toggle user active status or reset password.
     */
    public function toggleUserStatus(Request $request, User $user): RedirectResponse
    {
        $old = ['is_active' => $user->is_active];
        $user->update(['is_active' => ! $user->is_active]);

        AuditLogService::record(
            $request,
            'superadmin.user_status_toggled',
            'User',
            $user->id,
            $request->input('reason', 'Perubahan status aktif akun oleh Superadmin'),
            $old,
            ['is_active' => $user->is_active]
        );

        return back()->with('success', "Status akun {$user->name} diperbarui.");
    }

    /**
     * Soft delete user (permanent delete only by Superadmin).
     */
    public function deleteUser(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Tidak dapat menghapus akun yang sedang digunakan.');
        }

        $user->delete();

        AuditLogService::record(
            $request,
            'superadmin.user_soft_deleted',
            'User',
            $user->id,
            $request->input('reason', 'Penghapusan lunak (soft delete) akun oleh Superadmin'),
            ['username' => $user->username, 'deleted_at' => null],
            ['deleted_at' => now()->toDateTimeString()]
        );

        return back()->with('success', "Akun {$user->name} dipindahkan ke arsip (soft delete).");
    }

    /**
     * Restore soft-deleted user or student.
     */
    public function restoreUser(Request $request, int $userId): RedirectResponse
    {
        $user = User::withTrashed()->findOrFail($userId);
        $user->restore();

        AuditLogService::record(
            $request,
            'superadmin.user_restored',
            'User',
            $user->id,
            $request->input('reason', 'Pemulihan akun dari soft delete oleh Superadmin'),
            ['deleted_at' => 'deleted'],
            ['deleted_at' => null]
        );

        return back()->with('success', "Akun {$user->name} berhasil dipulihkan.");
    }

    /**
     * Superadmin Override: Unlock locked grades, KRS, or Academic Period (Mandatory reason).
     */
    public function overrideUnlock(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'target_type' => ['required', 'string', 'in:grade,study_plan,period'],
            'target_id' => ['required', 'integer'],
            'reason' => ['required', 'string', 'min:5'],
        ]);

        $old = [];
        $new = [];

        if ($data['target_type'] === 'grade') {
            $grade = StudentGrade::findOrFail($data['target_id']);
            $old = ['is_locked_by_akademik' => $grade->is_locked_by_akademik, 'is_finalized_by_lecturer' => $grade->is_finalized_by_lecturer];
            $grade->update(['is_locked_by_akademik' => false, 'is_finalized_by_lecturer' => false, 'locked_at' => null]);
            $new = ['is_locked_by_akademik' => false, 'is_finalized_by_lecturer' => false];
        } elseif ($data['target_type'] === 'study_plan') {
            $sp = StudyPlan::findOrFail($data['target_id']);
            $old = ['status' => $sp->status];
            $sp->update(['status' => 'draft', 'approved_at' => null]);
            $new = ['status' => 'draft'];
        } else {
            $period = AcademicPeriod::findOrFail($data['target_id']);
            $old = ['is_krs_open' => $period->is_krs_open, 'is_grading_open' => $period->is_grading_open];
            $period->update(['is_krs_open' => true, 'is_grading_open' => true]);
            $new = ['is_krs_open' => true, 'is_grading_open' => true];
        }

        AuditLogService::record(
            $request,
            'superadmin.override_unlock',
            $data['target_type'],
            $data['target_id'],
            $data['reason'],
            $old,
            $new
        );

        return back()->with('success', 'Override Superadmin berhasil membuka kunci data dan tercatat di Audit Log.');
    }

    /**
     * Superadmin Impersonate another user (logged + clear banner).
     */
    public function impersonate(Request $request, User $user): RedirectResponse
    {
        $admin = $request->user();

        AuditLogService::record(
            $request,
            'superadmin.impersonate_start',
            'User',
            $user->id,
            $request->input('reason', 'Reproduksi & penanganan masalah pengguna'),
            ['admin_id' => $admin->id],
            ['impersonated_user_id' => $user->id, 'impersonated_role' => $user->role]
        );

        $request->session()->put('impersonator_id', $admin->id);
        $request->session()->put('active_role', $user->role);
        Auth::login($user);

        return redirect()->route('siakad.portal')
            ->with('success', "Mode Impersonate aktif sebagai {$user->name} ({$user->role_label}).");
    }

    /**
     * Stop impersonating and return to Superadmin account.
     */
    public function stopImpersonate(Request $request): RedirectResponse
    {
        $impersonatorId = $request->session()->pull('impersonator_id');
        if (! $impersonatorId) {
            return redirect()->route('siakad.portal');
        }

        $admin = User::findOrFail($impersonatorId);
        $request->session()->put('active_role', $admin->role);
        Auth::login($admin);

        AuditLogService::record(
            $request,
            'superadmin.impersonate_stop',
            'User',
            $admin->id,
            'Mengakhiri sesi impersonate kembali ke Superadmin'
        );

        return redirect()->route('siakad.portal')
            ->with('success', 'Berhasil kembali ke akun Superadmin.');
    }
}
