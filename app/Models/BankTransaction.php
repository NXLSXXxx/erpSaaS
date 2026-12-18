<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BankTransaction extends Model
{
    protected $fillable = ['company_id', 'branch_id', 'bank_name', 'account_number', 'transaction_date', 'reference', 'description', 'income', 'expense', 'cash_movement_id', 'reconciled', 'reconciled_at'];

    protected function casts(): array
    {
        return ['transaction_date' => 'date', 'income' => 'decimal:2', 'expense' => 'decimal:2', 'reconciled' => 'boolean', 'reconciled_at' => 'datetime'];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function cashMovement(): BelongsTo
    {
        return $this->belongsTo(CashMovement::class);
    }
}
