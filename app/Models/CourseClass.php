<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'siakad_class_id',
        'course_id',
        'class_code',
        'lecturer_id',
        'academic_year',
        'semester_type',
        'schedule_day',
        'schedule_time',
        'room',
        'quota',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function lecturer(): BelongsTo
    {
        return $this->belongsTo(Lecturer::class);
    }

    public function studyPlanItems(): HasMany
    {
        return $this->hasMany(StudyPlanItem::class);
    }

    /**
     * Mahasiswa yang terdaftar pada kelas ini (melalui KRS yang disetujui).
     */
    public function activeRoster(): HasMany
    {
        return $this->hasMany(StudyPlanItem::class)->where('status', 'active');
    }

    public function meetings(): HasMany
    {
        return $this->hasMany(ClassMeeting::class)->orderBy('meeting_number');
    }
}
