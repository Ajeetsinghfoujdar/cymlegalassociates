<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\LoginActivity;
use Illuminate\Http\Request;

class AuditLogger
{
    public static function log(
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        ?string $description = null,
        ?array $oldValues = null,
        ?array $newValues = null,
        ?int $userId = null
    ): AuditLog {
        $request = request();

        return AuditLog::create([
            'user_id' => $userId ?? auth()->id(),
            'action' => $action,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'description' => $description,
            'old_values' => $oldValues,
            'new_values' => $newValues,
            'ip_address' => $request instanceof Request ? $request->ip() : null,
            'user_agent' => $request instanceof Request ? substr((string) $request->userAgent(), 0, 500) : null,
        ]);
    }

    public static function logLogin(?int $userId, string $email, string $status): LoginActivity
    {
        $request = request();

        return LoginActivity::create([
            'user_id' => $userId,
            'email' => $email,
            'status' => $status,
            'ip_address' => $request instanceof Request ? $request->ip() : null,
            'user_agent' => $request instanceof Request ? substr((string) $request->userAgent(), 0, 500) : null,
            'logged_in_at' => now(),
        ]);
    }
}
