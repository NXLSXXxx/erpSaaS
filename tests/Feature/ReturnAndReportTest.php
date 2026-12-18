<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Product;
use App\Models\Warehouse;
use App\Services\InventoryService;
use App\Services\SaleReturnService;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReturnAndReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_return_restores_inventory(): void
    {
        $company = Company::create(['name' => 'Tienda', 'slug' => 'tienda']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-1', 'name' => 'Producto', 'sale_price' => 10]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'P']);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 5);
        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 2]], [['method' => 'cash', 'amount' => 20]]);
        app(SaleReturnService::class)->create($company, $sale, [['product_id' => $product->id, 'quantity' => 1]]);

        $this->assertDatabaseHas('stock_balances', ['product_id' => $product->id, 'quantity' => 4]);
        $this->assertDatabaseCount('sale_returns', 1);
    }
}
