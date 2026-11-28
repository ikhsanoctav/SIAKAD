<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyPlan extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'academic_year',
        'semester_type',
        'total_credits',
        'status',
        'advisor_id',
        'approved_at',
        'advisor_notes',
    ];

    protected $casts = [
        'approved_at' => 'datetime',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function advisor(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class, 'advisor_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(StudyPlanItem::class);
    }

    public function activeItems(): HasMany
    {
        return $this->hasMany(StudyPlanItem::class)->where('status', 'active');
    }
}
