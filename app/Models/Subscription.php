<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Subscription extends Model
{
    protected $fillable = ['company_id', 'plan_id', 'status', 'starts_at', 'ends_at', 'trial_ends_at', 'provider', 'provider_subscription_id'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime', 'ends_at' => 'datetime', 'trial_ends_at' => 'datetime'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Plan::class);
    }

    public function isUsable(?Carbon $at = null): bool
    {
        $at ??= now();

        if (! in_array($this->status, ['active', 'trialing'], true)) {
            return false;
        }

        return ! $this->ends_at || $this->ends_at->greaterThanOrEqualTo($at);
    }
}
