<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventoryService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class InventoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_inventory_service_records_movements_and_updates_balance(): void
    {
        $company = Company::create(['name' => 'Bodega Demo', 'slug' => 'bodega-demo']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'AR-001', 'name' => 'Arroz', 'sale_price' => 4.50]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL', 'is_default' => true]);

        $service = app(InventoryService::class);
        $service->move($product, $warehouse, 'purchase', 10, attributes: ['unit_cost' => 3.20]);
        $service->move($product, $warehouse, 'sale', 3);

        $this->assertDatabaseHas('stock_balances', ['product_id' => $product->id, 'warehouse_id' => $warehouse->id, 'quantity' => 7]);
        $this->assertDatabaseCount('stock_movements', 2);
    }

    public function test_inventory_rejects_negative_resulting_stock(): void
    {
        $company = Company::create(['name' => 'Bodega Demo', 'slug' => 'bodega-demo']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'AR-001', 'name' => 'Arroz']);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);

        $this->expectException(ValidationException::class);
        app(InventoryService::class)->move($product, $warehouse, 'sale', 1);
    }
}
