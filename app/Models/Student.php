<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    use HasFactory;

    protected $fillable = [
        'npm',
        'name',
        'email',
        'faculty',
        'department',
        'entry_year',
        'semester',
        'status',
        'advisor_id',
        'phone',
    ];

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class, 'advisor_id');
    }

    public function studyPlans(): HasMany
    {
        return $this->hasMany(StudyPlan::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(ClassAttendance::class);
    }
}
