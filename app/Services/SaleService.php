<?php

namespace App\Services;

use App\Models\CashMovement;
use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Sale;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleService
{
    public function __construct(private readonly InventoryService $inventory) {}

    public function create(
        Company $company,
        Warehouse $warehouse,
        array $items,
        array $payments,
        ?User $user = null,
        ?Customer $customer = null,
        ?CashRegister $cashRegister = null,
        float $taxRate = 0,
    ): Sale {
        if ($warehouse->company_id !== $company->id) {
            throw ValidationException::withMessages(['warehouse' => 'El almacén no pertenece a la empresa.']);
        }
        if ($customer && $customer->company_id !== $company->id) {
            throw ValidationException::withMessages(['customer' => 'El cliente no pertenece a la empresa.']);
        }
        if ($cashRegister && ($cashRegister->company_id !== $company->id || $cashRegister->status !== 'open')) {
            throw ValidationException::withMessages(['cash_register' => 'La caja no es válida o no está abierta.']);
        }
        if ($items === []) {
            throw ValidationException::withMessages(['items' => 'La venta debe contener al menos un producto.']);
        }

        $taxRate = max(0, $taxRate);

        return DB::transaction(function () use ($company, $warehouse, $items, $payments, $user, $customer, $cashRegister, $taxRate) {
            $subtotal = 0;
            $normalizedItems = [];

            foreach ($items as $item) {
                $product = $item['product'];
                if ($product->company_id !== $company->id) {
                    throw ValidationException::withMessages(['items' => 'Todos los productos deben pertenecer a la empresa.']);
                }
                $quantity = (float) $item['quantity'];
                $unitPrice = (float) ($item['unit_price'] ?? $product->sale_price);
                $discount = (float) ($item['discount'] ?? 0);
                if ($quantity <= 0 || $unitPrice < 0 || $discount < 0) {
                    throw ValidationException::withMessages(['items' => 'Cantidad, precio y descuento deben ser válidos.']);
                }
                $lineTotal = max(0, ($quantity * $unitPrice) - $discount);
                $lineTax = $taxRate > 0 ? round($lineTotal * $taxRate / (100 + $taxRate), 2) : 0;
                $subtotal += $lineTotal;
                $normalizedItems[] = compact('product', 'quantity', 'unitPrice', 'discount', 'lineTotal', 'lineTax');
            }

            $total = round($subtotal, 2);
            $tax = $taxRate > 0 ? round($subtotal * $taxRate / (100 + $taxRate), 2) : 0;
            $paid = round(collect($payments)->sum(fn (array $payment) => (float) $payment['amount']), 2);
            if ($paid > $total) {
                throw ValidationException::withMessages(['payments' => 'El importe pagado no puede superar el total de la venta.']);
            }
            $paymentStatus = $paid >= $total ? 'paid' : ($paid > 0 ? 'partial' : 'pending');
            $balanceDue = round(max(0, $total - $paid), 2);
            if ($customer && $balanceDue > 0) {
                $currentBalance = (float) Sale::where('company_id', $company->id)->where('customer_id', $customer->id)->whereIn('payment_status', ['pending', 'partial'])->sum('balance_due');
                if ($currentBalance + $balanceDue > (float) $customer->credit_limit) {
                    throw ValidationException::withMessages(['payments' => 'La venta supera el límite de crédito disponible del cliente.']);
                }
            }

            $sale = Sale::create([
                'company_id' => $company->id,
                'warehouse_id' => $warehouse->id,
                'user_id' => $user?->id,
                'customer_id' => $customer?->id,
                'number' => 'V-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)),
                'status' => 'completed',
                'payment_status' => $paymentStatus,
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
                'paid_amount' => $paid,
                'balance_due' => $balanceDue,
                'sold_at' => now(),
            ]);

            foreach ($normalizedItems as $item) {
                $sale->items()->create([
                    'company_id' => $company->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unitPrice'],
                    'discount' => $item['discount'],
                    'tax' => $item['lineTax'],
                    'total' => $item['lineTotal'],
                ]);
                $this->inventory->move($item['product'], $warehouse, 'sale', $item['quantity'], $user, ['reference_type' => Sale::class, 'reference_id' => $sale->id]);
            }

            foreach ($payments as $payment) {
                $sale->payments()->create(['company_id' => $company->id, 'method' => $payment['method'], 'amount' => $payment['amount'], 'reference' => $payment['reference'] ?? null, 'paid_at' => now()]);
                if ($cashRegister) {
                    CashMovement::create(['company_id' => $company->id, 'cash_register_id' => $cashRegister->id, 'user_id' => $user?->id, 'type' => 'sale', 'amount' => $payment['amount'], 'sale_id' => $sale->id, 'occurred_at' => now()]);
                }
            }

            return $sale->load(['items.product', 'payments']);
        });
    }
}
