<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassMeeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_class_id',
        'meeting_number',
        'meeting_date',
        'start_time',
        'end_time',
        'topic',
        'qr_code_token',
        'is_qr_active',
        'qr_expires_at',
        'method',
        'is_replacement',
        'replacement_status',
        'replacement_reason',
        'replacement_date',
        'replacement_start_time',
        'replacement_end_time',
        'requested_by',
        'approved_by',
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
            'replacement_date' => 'date:Y-m-d',
            'is_qr_active' => 'boolean',
            'is_replacement' => 'boolean',
            'qr_expires_at' => 'datetime',
        ];
    }

    public function courseClass(): BelongsTo
    {
        return $this->belongsTo(CourseClass::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(ClassAttendance::class);
    }
}
