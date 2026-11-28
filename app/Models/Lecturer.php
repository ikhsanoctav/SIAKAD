<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lecturer extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip',
        'nidn',
        'name',
        'academic_title',
        'email',
        'faculty',
        'department',
        'is_advisor',
        'phone',
    ];

    protected $casts = [
        'is_advisor' => 'boolean',
    ];

    /**
     * Kelas-kelas perkuliahan yang diampu oleh Dosen ini.
     */
    public function courseClasses(): HasMany
    {
        return $this->hasMany(CourseClass::class);
    }

    /**
     * Mahasiswa bimbingan perwalian (Dosen Wali).
     */
    public function advisees(): HasMany
    {
        return $this->hasMany(Student::class, 'advisor_id');
    }

    /**
     * KRS / Perwalian yang disetujui oleh Dosen ini.
     */
    public function approvedStudyPlans(): HasMany
    {
        return $this->hasMany(StudyPlan::class, 'advisor_id');
    }
}
