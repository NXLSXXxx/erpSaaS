<?php

namespace Tests\Feature;

use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\PurchaseService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PurchaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_receiving_purchase_increases_stock_updates_cost_and_creates_payable(): void
    {
        $company = Company::create(['name' => 'Distribuidora Demo', 'slug' => 'distribuidora-demo']);
        $supplier = Supplier::create(['company_id' => $company->id, 'name' => 'Proveedor Demo']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'ACE-001', 'name' => 'Aceite']);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);

        $purchase = app(PurchaseService::class)->receive($company, $warehouse, $supplier, [['product' => $product, 'quantity' => 12, 'unit_cost' => 8.50]], [['method' => 'credit', 'amount' => 20]]);

        $this->assertSame('partial', $purchase->payment_status);
        $this->assertDatabaseHas('purchases', ['id' => $purchase->id, 'balance_due' => 82]);
        $this->assertDatabaseHas('stock_balances', ['product_id' => $product->id, 'warehouse_id' => $warehouse->id, 'quantity' => 12]);
        $this->assertDatabaseHas('products', ['id' => $product->id, 'purchase_price' => 8.50]);
    }

    public function test_purchase_records_igv_included_in_the_final_cost(): void
    {
        $company = Company::create(['name' => 'Distribuidora Demo', 'slug' => 'distribuidora-demo']);
        $supplier = Supplier::create(['company_id' => $company->id, 'name' => 'Proveedor Demo']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'ACE-002', 'name' => 'Aceite']);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);

        $purchase = app(PurchaseService::class)->receive($company, $warehouse, $supplier, [['product' => $product, 'quantity' => 1, 'unit_cost' => 118]], [['method' => 'cash', 'amount' => 118]], null, [], 18);

        $this->assertSame('118.00', (string) $purchase->total);
        $this->assertSame('18.00', (string) $purchase->tax);
        $this->assertDatabaseHas('purchase_items', ['purchase_id' => $purchase->id, 'tax' => 18]);
    }

    public function test_cash_purchase_records_a_cash_outflow(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Distribuidora Demo', 'slug' => 'distribuidora-demo']);
        $supplier = Supplier::create(['company_id' => $company->id, 'name' => 'Proveedor Demo']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'ACE-003', 'name' => 'Aceite']);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);
        $register = CashRegister::create(['company_id' => $company->id, 'warehouse_id' => $warehouse->id, 'user_id' => $user->id, 'status' => 'open', 'opening_amount' => 100, 'opened_at' => now()]);

        $purchase = app(PurchaseService::class)->receive($company, $warehouse, $supplier, [['product' => $product, 'quantity' => 1, 'unit_cost' => 20]], [['method' => 'cash', 'amount' => 20]], $user, [], 0, $register);

        $this->assertDatabaseHas('cash_movements', ['cash_register_id' => $register->id, 'purchase_id' => $purchase->id, 'type' => 'purchase', 'amount' => 20]);
    }
}
