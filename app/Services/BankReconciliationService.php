<?php

namespace App\Services;

use App\Models\BankTransaction;
use App\Models\CashMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BankReconciliationService
{
    public function reconcile(BankTransaction $transaction, CashMovement $movement): BankTransaction
    {
        if ($transaction->company_id !== $movement->company_id) {
            throw ValidationException::withMessages(['transaction' => 'Los movimientos no pertenecen a la misma empresa.']);
        }
        $bankAmount = round((float) $transaction->income - (float) $transaction->expense, 2);
        $cashAmount = round((float) $movement->amount * (in_array($movement->type, ['purchase', 'expense', 'withdrawal'], true) ? -1 : 1), 2);
        if ($bankAmount !== $cashAmount) {
            throw ValidationException::withMessages(['transaction' => 'Los importes no coinciden.']);
        }

        return DB::transaction(function () use ($transaction, $movement) {
            $transaction->update(['cash_movement_id' => $movement->id, 'reconciled' => true, 'reconciled_at' => now()]);

            return $transaction->fresh();
        });
    }
}
