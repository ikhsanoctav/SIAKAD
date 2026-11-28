<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HelpdeskTicket extends Model
{
    protected $fillable = [
        'user_id',
        'ticket_number',
        'category',
        'subject',
        'description',
        'priority',
        'status',
        'assigned_to_role',
        'resolution_notes',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
