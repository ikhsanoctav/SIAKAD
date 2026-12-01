<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name', 'email', 'username', 'role', 'is_active', 'two_factor_enabled',
    'scope_level', 'scope_faculty', 'scope_department', 'password',
    'phone', 'gender', 'religion', 'birth_place', 'birth_date',
    'faculty', 'department', 'entry_year', 'semester',
    'address', 'longitude', 'latitude', 'province', 'regency', 'district', 'village',
    'father_name', 'mother_name', 'father_job', 'mother_job',
    'parent_address', 'parent_income_father', 'parent_income_mother', 'parent_phone',
    'school_name', 'school_phone', 'school_address', 'photo_path',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    public const ROLE_SUPERADMIN = 'superadmin';

    public const ROLE_AKADEMIK = 'akademik';

    public const ROLE_ADMIN_SIAKAD = 'admin_siakad';

    public const ROLE_TU = 'tu';

    public const ROLE_KEUANGAN = 'keuangan';

    public const ROLE_ADMIN_WR2 = 'admin_wr2';

    public const ROLE_ADMIN_WR3 = 'admin_wr3';

    public const ROLE_DOSEN = 'dosen';

    public const ROLE_ASISTEN_DOSEN = 'asisten_dosen';

    public const ROLE_MAHASISWA = 'mahasiswa';

    public const ROLES = [
        self::ROLE_SUPERADMIN => 'Super Admin',
        self::ROLE_AKADEMIK => 'Admin Akademik (BAAK)',
        self::ROLE_ADMIN_SIAKAD => 'Admin SIAKAD (Puskom)',
        self::ROLE_TU => 'Tata Usaha (TU)',
        self::ROLE_KEUANGAN => 'Bagian Keuangan',
        self::ROLE_ADMIN_WR2 => 'Admin WR II (Keuangan & Umum)',
        self::ROLE_ADMIN_WR3 => 'Admin WR III (Kemahasiswaan)',
        self::ROLE_DOSEN => 'Dosen Pengampu',
        self::ROLE_ASISTEN_DOSEN => 'Asisten Dosen (Asdos)',
        self::ROLE_MAHASISWA => 'Mahasiswa',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var list<string>
     */
    protected $appends = ['role_label', 'available_roles', 'scope_label'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'two_factor_enabled' => 'boolean',
            'birth_date' => 'date:Y-m-d',
        ];
    }

    public function userRoles(): HasMany
    {
        return $this->hasMany(UserRole::class);
    }

    public function assistantAssignments(): HasMany
    {
        return $this->hasMany(AssistantAssignment::class);
    }

    public function activeAssistantAssignments(): HasMany
    {
        return $this->hasMany(AssistantAssignment::class)->where('status', 'active');
    }

    public static function labelForRole(?string $role): string
    {
        return match ($role) {
            self::ROLE_SUPERADMIN => 'Super Admin',
            self::ROLE_AKADEMIK, 'admin_akademik' => 'Admin Akademik (BAAK)',
            self::ROLE_ADMIN_SIAKAD, 'admin' => 'Admin SIAKAD (Puskom)',
            self::ROLE_TU, 'tata_usaha' => 'Tata Usaha (TU)',
            self::ROLE_KEUANGAN => 'Bagian Keuangan',
            self::ROLE_ADMIN_WR2, 'wr2', 'wr_2' => 'Admin WR II (Keuangan & Umum)',
            self::ROLE_ADMIN_WR3, 'wr3', 'wr_3' => 'Admin WR III (Kemahasiswaan)',
            self::ROLE_DOSEN, 'lecturer' => 'Dosen Pengampu',
            self::ROLE_ASISTEN_DOSEN, 'asdos' => 'Asisten Dosen (Asdos)',
            self::ROLE_MAHASISWA, 'student' => 'Mahasiswa',
            default => ucfirst($role ?? 'Pengguna'),
        };
    }

    /**
     * Human-readable label for user primary role.
     */
    public function getRoleLabelAttribute(): string
    {
        return static::labelForRole($this->role);
    }

    /**
     * All roles available to this user (multi-role + assignment-based Asisten Dosen).
     *
     * @return array<int, array{key: string, label: string}>
     */
    public function getAvailableRolesAttribute(): array
    {
        $roles = [$this->role];

        if ($this->relationLoaded('userRoles')) {
            foreach ($this->userRoles as $ur) {
                $roles[] = $ur->role;
            }
        } else {
            foreach ($this->userRoles()->pluck('role') as $r) {
                $roles[] = $r;
            }
        }

        // Assignment-based Asisten Dosen: active only when user has an active assignment
        $hasAsdosAssignment = $this->relationLoaded('activeAssistantAssignments')
            ? $this->activeAssistantAssignments->isNotEmpty()
            : $this->activeAssistantAssignments()->exists();

        if ($hasAsdosAssignment) {
            $roles[] = self::ROLE_ASISTEN_DOSEN;
        }

        $uniqueRoles = array_values(array_unique(array_filter($roles)));

        return array_map(fn (string $r) => [
            'key' => $r,
            'label' => static::labelForRole($r),
        ], $uniqueRoles);
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_SUPERADMIN, self::ROLE_ADMIN_SIAKAD, 'admin'], true);
    }

    public function isAkademik(): bool
    {
        return in_array($this->role, [self::ROLE_AKADEMIK, 'admin_akademik', self::ROLE_SUPERADMIN], true);
    }

    public function isAdminSiakad(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN_SIAKAD, 'admin', self::ROLE_SUPERADMIN], true);
    }

    public function isTu(): bool
    {
        return in_array($this->role, [self::ROLE_TU, 'tata_usaha', self::ROLE_SUPERADMIN], true);
    }

    public function isKeuangan(): bool
    {
        return in_array($this->role, [self::ROLE_KEUANGAN, self::ROLE_SUPERADMIN], true);
    }

    public function isWr2(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN_WR2, 'wr2', 'wr_2', self::ROLE_SUPERADMIN], true);
    }

    public function isWr3(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN_WR3, 'wr3', 'wr_3', self::ROLE_SUPERADMIN], true);
    }

    public function isDosen(): bool
    {
        return in_array($this->role, [self::ROLE_DOSEN, 'lecturer'], true);
    }

    public function isAsdos(): bool
    {
        return in_array($this->role, [self::ROLE_ASISTEN_DOSEN, 'asdos'], true);
    }

    public function isMahasiswa(): bool
    {
        return in_array($this->role, [self::ROLE_MAHASISWA, 'student'], true);
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [
            self::ROLE_SUPERADMIN,
            self::ROLE_AKADEMIK,
            self::ROLE_ADMIN_SIAKAD,
            self::ROLE_ADMIN_WR2,
            self::ROLE_ADMIN_WR3,
            'admin',
            'admin_akademik',
        ], true);
    }

    /**
     * Check if user has one of the given roles (checking primary, multi-role, and active role).
     *
     * @param  string|array<int, string>  $roles
     */
    public function hasRole(string|array $roles): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        $roles = is_array($roles) ? $roles : func_get_args();
        $userRoles = array_column($this->available_roles, 'key');

        return count(array_intersect($userRoles, $roles)) > 0;
    }

    /**
     * Human-readable label for account data scope (Fakultas / Prodi).
     */
    public function getScopeLabelAttribute(): string
    {
        return match ($this->scope_level) {
            'faculty' => 'TU Fakultas: '.($this->scope_faculty ?: '-'),
            'department' => 'TU Prodi: '.($this->scope_department ?: '-'),
            default => 'Akses Global',
        };
    }

    /**
     * Check whether this account can access a student/record in the given department/faculty.
     */
    public function canAccessScope(?string $department, ?string $faculty = null): bool
    {
        if ($this->isSuperAdmin() || ! $this->scope_level || $this->scope_level === 'global') {
            return true;
        }

        if ($this->scope_level === 'faculty') {
            return $this->scope_faculty && $faculty && strcasecmp($this->scope_faculty, $faculty) === 0;
        }

        if ($this->scope_level === 'department') {
            return $this->scope_department && $department && strcasecmp($this->scope_department, $department) === 0;
        }

        return false;
    }
}
