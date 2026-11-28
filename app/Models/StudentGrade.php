<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentGrade extends Model
{
    protected $fillable = [
        'study_plan_item_id',
        'task_score',
        'practicum_score',
        'uts_score',
        'uas_score',
        'final_score',
        'grade_letter',
        'grade_point',
        'is_draft_by_asdos',
        'is_finalized_by_lecturer',
        'is_locked_by_akademik',
        'finalized_at',
        'locked_at',
    ];

    protected function casts(): array
    {
        return [
            'task_score' => 'decimal:2',
            'practicum_score' => 'decimal:2',
            'uts_score' => 'decimal:2',
            'uas_score' => 'decimal:2',
            'final_score' => 'decimal:2',
            'grade_point' => 'decimal:2',
            'is_draft_by_asdos' => 'boolean',
            'is_finalized_by_lecturer' => 'boolean',
            'is_locked_by_akademik' => 'boolean',
            'finalized_at' => 'datetime',
            'locked_at' => 'datetime',
        ];
    }

    public function studyPlanItem(): BelongsTo
    {
        return $this->belongsTo(StudyPlanItem::class);
    }

    /**
     * Convert numeric score to letter grade and grade point (Lulus minimal C).
     *
     * @return array{letter: string, point: float}
     */
    public static function convertScore(float $score): array
    {
        return match (true) {
            $score >= 85 => ['letter' => 'A', 'point' => 4.00],
            $score >= 75 => ['letter' => 'B', 'point' => 3.00],
            $score >= 60 => ['letter' => 'C', 'point' => 2.00],
            $score >= 45 => ['letter' => 'D', 'point' => 1.00],
            default => ['letter' => 'E', 'point' => 0.00],
        };
    }
}
