<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Sale;
use App\Models\SaleReturn;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class SaleReturnService
{
    public function __construct(private readonly InventoryService $inventory) {}

    public function create(Company $company, Sale $sale, array $items, ?User $user = null, ?string $reason = null): SaleReturn
    {
        if ($sale->company_id !== $company->id) {
            throw ValidationException::withMessages(['sale' => 'La venta no pertenece a la empresa.']);
        }

        return DB::transaction(function () use ($company, $sale, $items, $user, $reason) {
            $soldItems = $sale->items()->get()->keyBy('product_id');
            $returnedAlready = $sale->returns()->with('items')->get()->flatMap->items->groupBy('product_id')->map(fn ($rows) => $rows->sum('quantity'));
            $total = 0;
            $return = SaleReturn::create(['company_id' => $company->id, 'sale_id' => $sale->id, 'warehouse_id' => $sale->warehouse_id, 'user_id' => $user?->id, 'number' => 'DV-'.now()->format('YmdHis').'-'.Str::upper(Str::random(4)), 'reason' => $reason, 'returned_at' => now()]);

            foreach ($items as $item) {
                $saleItem = $soldItems->get($item['product_id']);
                $quantity = (float) $item['quantity'];
                $available = (float) ($saleItem?->quantity ?? 0) - (float) ($returnedAlready->get($item['product_id'], 0));
                if (! $saleItem || $quantity <= 0 || $quantity > $available) {
                    throw ValidationException::withMessages(['items' => 'La cantidad devuelta supera la cantidad vendida.']);
                }
                $lineTotal = round($quantity * (float) $saleItem->unit_price, 2);
                $total += $lineTotal;
                $return->items()->create(['company_id' => $company->id, 'product_id' => $saleItem->product_id, 'quantity' => $quantity, 'unit_price' => $saleItem->unit_price, 'total' => $lineTotal]);
                $this->inventory->move($saleItem->product, $sale->warehouse, 'return', $quantity, $user, ['reference_type' => SaleReturn::class, 'reference_id' => $return->id]);
            }
            if ($total <= 0) {
                throw ValidationException::withMessages(['items' => 'La devolución debe contener productos.']);
            }
            $return->update(['total' => $total]);

            return $return->load('items.product');
        });
    }
}
