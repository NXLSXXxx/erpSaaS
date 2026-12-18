<?php

namespace App\Models\Concerns;

use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

trait Auditable
{
    protected static function bootAuditable(): void
    {
        static::created(function ($model) {
            $model->writeAudit('created', [], $model->getAttributes());
        });
        static::updated(function ($model) {
            $model->writeAudit('updated', $model->getOriginal(), $model->getChanges());
        });
        static::deleted(function ($model) {
            $model->writeAudit('deleted', $model->getAttributes(), []);
        });
    }

    protected function writeAudit(string $action, array $oldValues, array $newValues): void
    {
        if (! isset($this->company_id)) {
            return;
        }
        AuditLog::create(['company_id' => $this->company_id, 'user_id' => Auth::id(), 'action' => $action, 'auditable_type' => $this::class, 'auditable_id' => $this->getKey(), 'old_values' => $oldValues, 'new_values' => $newValues, 'ip_address' => app()->runningInConsole() ? null : request()->ip(), 'user_agent' => app()->runningInConsole() ? null : request()->userAgent()]);
    }
}
