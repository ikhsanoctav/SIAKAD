<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogService
{
    /**
     * Record an immutable audit trail entry.
     *
     * @param  array<string, mixed>|null  $oldValues
     * @param  array<string, mixed>|null  $newValues
     */
    public static function record(
        Request $request,
        string $action,
        ?string $targetType = null,
        string|int|null $targetId = null,
        ?string $reason = null,
        ?array $oldValues = null,
        ?array $newValues = null
    ): AuditLog {
        $user = $request->user();
        $activeRole = $user
            ? (($request->hasSession() ? $request->session()->get('active_role') : null) ?: $user->role)
            : 'guest';

        return AuditLog::create([
            'user_id' => $user?->id,
            'actor_name' => $user?->name ?? 'System / Guest',
            'actor_role' => $activeRole,
            'action' => $action,
            'target_type' => $targetType,
            'target_id' => $targetId !== null ? (string) $targetId : null,
            'reason' => $reason,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'created_at' => now(),
        ]);
    }
}
