<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'is_platform_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_users')->withPivot(['role_id', 'branch_id', 'is_owner', 'active'])->withTimestamps();
    }

    public function accessibleBranches(Company $company): Collection
    {
        $membership = $this->companies()->whereKey($company->id)->first();
        $query = $company->branches()->where('active', true)->orderBy('name');

        if (! $membership?->pivot?->is_owner && $membership?->pivot?->branch_id) {
            $query->whereKey($membership->pivot->branch_id);
        }

        return $query->get();
    }

    public function firstAccessibleBranchId(Company $company): ?int
    {
        return $this->accessibleBranches($company)->first()?->id;
    }

    public function activePlan(?int $companyId = null): ?Plan
    {
        $company = $this->companies()->whereKey($companyId ?? session('company_id'))->first();

        $subscription = $company?->subscriptions()->with('plan')->latest()->first();

        return $subscription?->isUsable() ? $subscription->plan : null;
    }

    public function hasPlanFeature(string $feature, ?int $companyId = null): bool
    {
        if ($this->is_platform_admin) {
            return true;
        }

        $plan = $this->activePlan($companyId);

        return ! $plan || $plan->hasFeature($feature);
    }

    public function hasPermission(string $permission, ?int $companyId = null): bool
    {
        if ($this->is_platform_admin) {
            return true;
        }

        $company = $this->companies()->whereKey($companyId ?? session('company_id'))->first();
        $roleId = $company?->pivot?->role_id;
        if (! $roleId) {
            return (bool) $company?->pivot?->is_owner;
        }

        return Cache::remember("permission:{$this->id}:{$company->id}:{$roleId}:{$permission}", now()->addMinutes(5), fn () => Role::find($roleId)?->permissions()->where('slug', $permission)->exists() ?? false);
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_platform_admin' => 'boolean',
        ];
    }
}
