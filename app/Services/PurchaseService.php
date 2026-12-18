<?php

namespace App\Services;

use App\Models\CashMovement;
use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PurchaseService
{
    public function __construct(private readonly InventoryService $inventory) {}

    public function receive(
        Company $company,
        Warehouse $warehouse,
        Supplier $supplier,
        array $items,
        array $payments = [],
        ?User $user = null,
        array $attributes = [],
        float $taxRate = 0,
        ?CashRegister $cashRegister = null,
    ): Purchase {
        if ($warehouse->company_id !== $company->id || $supplier->company_id !== $company->id) {
            throw ValidationException::withMessages(['company' => 'El almacén y proveedor deben pertenecer a la empresa.']);
        }
        if ($items === []) {
            throw ValidationException::withMessages(['items' => 'La compra debe contener al menos un producto.']);
        }

        $taxRate = max(0, $taxRate);

        if ($cashRegister && ($cashRegister->company_id !== $company->id || $cashRegister->status !== 'open' || $cashRegister->warehouse_id !== $warehouse->id)) {
            throw ValidationException::withMessages(['cash_register' => 'La caja no es válida para esta compra.']);
        }

        return DB::transaction(function () use ($company, $warehouse, $supplier, $items, $payments, $user, $attributes, $taxRate, $cashRegister) {
            $subtotal = 0;
            $normalizedItems = [];

            foreach ($items as $item) {
                $product = $item['product'];
                if ($product->company_id !== $company->id) {
                    throw ValidationException::withMessages(['items' => 'Todos los productos deben pertenecer a la empresa.']);
                }
                $quantity = (float) $item['quantity'];
                $unitCost = (float) $item['unit_cost'];
                $discount = (float) ($item['discount'] ?? 0);
                if ($quantity <= 0 || $unitCost < 0 || $discount < 0) {
                    throw ValidationException::withMessages(['items' => 'Cantidad, costo y descuento deben ser válidos.']);
                }
                $lineTotal = max(0, ($quantity * $unitCost) - $discount);
                $lineTax = $taxRate > 0 ? round($lineTotal * $taxRate / (100 + $taxRate), 2) : 0;
                $subtotal += $lineTotal;
                $normalizedItems[] = compact('product', 'quantity', 'unitCost', 'discount', 'lineTotal', 'lineTax', 'item');
            }

            $total = round($subtotal, 2);
            $tax = $taxRate > 0 ? round($subtotal * $taxRate / (100 + $taxRate), 2) : 0;
            $paidAmount = round(collect($payments)->sum(fn (array $payment) => (float) $payment['amount']), 2);
            if ($paidAmount > $total) {
                throw ValidationException::withMessages(['payments' => 'El pago no puede superar el total de la compra.']);
            }
            $paymentStatus = $paidAmount >= $total ? 'paid' : ($paidAmount > 0 ? 'partial' : 'pending');

            $purchase = Purchase::create(array_merge([
                'company_id' => $company->id,
                'warehouse_id' => $warehouse->id,
                'supplier_id' => $supplier->id,
                'user_id' => $user?->id,
                'number' => 'C-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),
                'status' => 'received',
                'payment_status' => $paymentStatus,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'paid_amount' => $paidAmount,
                'balance_due' => max(0, $total - $paidAmount),
                'received_at' => now(),
            ], $attributes));

            foreach ($normalizedItems as $item) {
                $purchase->items()->create([
                    'company_id' => $company->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_cost' => $item['unitCost'],
                    'discount' => $item['discount'],
                    'tax' => $item['lineTax'],
                    'total' => $item['lineTotal'],
                    'lot_number' => $item['item']['lot_number'] ?? null,
                    'expires_at' => $item['item']['expires_at'] ?? null,
                ]);
                $this->inventory->move($item['product'], $warehouse, 'purchase', $item['quantity'], $user, [
                    'unit_cost' => $item['unitCost'],
                    'reference_type' => Purchase::class,
                    'reference_id' => $purchase->id,
                    'lot_number' => $item['item']['lot_number'] ?? null,
                    'expires_at' => $item['item']['expires_at'] ?? null,
                ]);
                $item['product']->update(['purchase_price' => $item['unitCost']]);
            }

            foreach ($payments as $payment) {
                $purchase->payments()->create(['company_id' => $company->id, 'method' => $payment['method'], 'amount' => $payment['amount'], 'reference' => $payment['reference'] ?? null, 'paid_at' => now()]);
                if ($cashRegister && $payment['method'] === 'cash') {
                    CashMovement::create(['company_id' => $company->id, 'cash_register_id' => $cashRegister->id, 'user_id' => $user?->id, 'type' => 'purchase', 'amount' => $payment['amount'], 'purchase_id' => $purchase->id, 'occurred_at' => now()]);
                }
            }

            return $purchase->load(['items.product', 'payments', 'supplier']);
        });
    }
}
