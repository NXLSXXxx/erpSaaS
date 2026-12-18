<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockBalance;
use App\Models\StockMovement;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventoryService
{
    public function move(
        Product $product,
        Warehouse $warehouse,
        string $type,
        float $quantity,
        ?User $user = null,
        array $attributes = [],
    ): StockMovement {
        if ($product->company_id !== $warehouse->company_id) {
            throw ValidationException::withMessages(['warehouse' => 'El almacén no pertenece a la empresa del producto.']);
        }

        if ($quantity <= 0) {
            throw ValidationException::withMessages(['quantity' => 'La cantidad debe ser mayor que cero.']);
        }

        $direction = in_array($type, ['in', 'purchase', 'return'], true) ? 1 : -1;

        return DB::transaction(function () use ($product, $warehouse, $type, $quantity, $user, $attributes, $direction) {
            $balance = StockBalance::query()->lockForUpdate()->firstOrCreate(
                ['warehouse_id' => $warehouse->id, 'product_id' => $product->id],
                ['company_id' => $product->company_id, 'quantity' => 0, 'reserved_quantity' => 0],
            );

            $newQuantity = (float) $balance->quantity + ($quantity * $direction);
            if ($newQuantity < 0) {
                throw ValidationException::withMessages(['quantity' => 'El stock resultante no puede ser negativo.']);
            }

            $balance->update(['quantity' => $newQuantity, 'last_movement_at' => now()]);

            return StockMovement::create(array_merge([
                'company_id' => $product->company_id,
                'warehouse_id' => $warehouse->id,
                'product_id' => $product->id,
                'user_id' => $user?->id,
                'type' => $type,
                'quantity' => $quantity * $direction,
                'balance_after' => $newQuantity,
            ], $attributes));
        });
    }
}
