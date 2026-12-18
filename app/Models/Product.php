<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use Auditable;

    protected $fillable = ['company_id', 'category_id', 'unit_id', 'sku', 'barcode', 'name', 'description', 'purchase_price', 'sale_price', 'min_stock', 'max_stock', 'has_lots', 'has_expiration', 'active'];

    protected function casts(): array
    {
        return ['purchase_price' => 'decimal:2', 'sale_price' => 'decimal:2', 'min_stock' => 'decimal:3', 'max_stock' => 'decimal:3', 'has_lots' => 'boolean', 'has_expiration' => 'boolean', 'active' => 'boolean'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function stockBalances(): HasMany
    {
        return $this->hasMany(StockBalance::class);
    }

    public function stockMovements(): HasMany
    {
        return $this->hasMany(StockMovement::class);
    }
}
