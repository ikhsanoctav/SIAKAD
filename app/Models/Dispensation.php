<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dispensation extends Model
{
    protected $fillable = [
        'student_id',
        'academic_year',
        'semester_type',
        'dispensation_type',
        'reason',
        'agreed_deadline',
        'agreed_terms',
        'status',
        'wr2_proof_path',
        'wr2_notes',
        'wr2_approved_by',
        'wr2_approved_at',
        'keuangan_validated_by',
        'keuangan_validated_at',
    ];

    protected function casts(): array
    {
        return [
            'agreed_deadline' => 'date',
            'wr2_approved_at' => 'datetime',
            'keuangan_validated_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function wr2Approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'wr2_approved_by');
    }

    public function keuanganValidator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'keuangan_validated_by');
    }
}
