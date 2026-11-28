<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AssistantAssignment extends Model
{
    protected $fillable = [
        'user_id',
        'course_class_id',
        'assigned_by_lecturer_id',
        'academic_year',
        'semester_type',
        'can_attendance',
        'can_draft_grade',
        'can_upload_material',
        'status',
        'tasks_checklist',
        'logged_hours',
        'assigned_at',
        'ended_at',
    ];

    protected function casts(): array
    {
        return [
            'can_attendance' => 'boolean',
            'can_draft_grade' => 'boolean',
            'can_upload_material' => 'boolean',
            'tasks_checklist' => 'array',
            'logged_hours' => 'decimal:2',
            'assigned_at' => 'datetime',
            'ended_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function courseClass(): BelongsTo
    {
        return $this->belongsTo(CourseClass::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class, 'assigned_by_lecturer_id');
    }
}
