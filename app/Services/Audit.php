<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class Audit
{
    /**
     * Write one audit entry. A logging problem never breaks the real action.
     * Inside a DB transaction the entry rolls back together with the action.
     */
    public static function log(
        string $action,
        ?Model $subject = null,
        string $description = '',
        array $meta = [],
        ?int $tenantId = null
    ): void {
        try {
            AuditLog::create([
                'tenant_id' => $tenantId ?? auth()->user()?->tenant_id,
                'user_id' => auth()->id(),
                'action' => $action,
                'subject_type' => $subject ? class_basename($subject) : null,
                'subject_id' => $subject?->getKey(),
                'description' => mb_substr($description, 0, 255),
                'meta' => $meta ?: null,
                'ip_address' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            report($e);
        }
    }
}