<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AcademicPeriod extends Model
{
    protected $fillable = [
        'academic_year',
        'semester_type',
        'is_active',
        'is_krs_open',
        'is_krs_revision_open',
        'is_grading_open',
        'max_sks_default',
        'min_attendance_percent',
        'krs_start_date',
        'krs_end_date',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'is_krs_open' => 'boolean',
            'is_krs_revision_open' => 'boolean',
            'is_grading_open' => 'boolean',
            'krs_start_date' => 'date',
            'krs_end_date' => 'date',
        ];
    }

    public static function current(): ?self
    {
        return static::where('is_active', true)->first() ?? static::first();
    }
}
