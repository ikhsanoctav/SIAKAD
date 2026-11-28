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
    ];

    protected function casts(): array
    {
        return [
            'meeting_date' => 'date',
            'is_qr_active' => 'boolean',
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
