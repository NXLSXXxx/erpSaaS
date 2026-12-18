<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = ['name', 'slug', 'description', 'monthly_price', 'features', 'max_users', 'max_branches', 'active'];

    protected function casts(): array
    {
        return ['monthly_price' => 'decimal:2', 'features' => 'array', 'active' => 'boolean'];
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function hasFeature(string $feature): bool
    {
        $aliases = ['purchases' => 'Compras', 'customers' => 'Clientes', 'reports' => 'Reportes', 'electronic' => 'Facturación electrónica', 'banking' => 'Conciliación bancaria'];

        return in_array($feature, $this->features ?? [], true) || in_array($aliases[$feature] ?? $feature, $this->features ?? [], true) || in_array('Todo Negocio', $this->features ?? [], true) && in_array($feature, ['purchases', 'customers', 'reports'], true);
    }
}
