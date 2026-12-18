<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\CashRegister;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\InventoryService;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class SaleTest extends TestCase
{
    use RefreshDatabase;

    public function test_sale_creates_items_payment_and_reduces_inventory(): void
    {
        $company = Company::create(['name' => 'Tienda Demo', 'slug' => 'tienda-demo']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'GAS-001', 'name' => 'Gaseosa', 'sale_price' => 5]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 10);

        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 2]], [['method' => 'cash', 'amount' => 10]]);

        $this->assertSame('completed', $sale->status);
        $this->assertDatabaseHas('sales', ['id' => $sale->id, 'total' => 10]);
        $this->assertDatabaseHas('stock_balances', ['product_id' => $product->id, 'warehouse_id' => $warehouse->id, 'quantity' => 8]);
        $this->assertDatabaseCount('payments', 1);
    }

    public function test_sale_can_be_registered_with_partial_payment(): void
    {
        $company = Company::create(['name' => 'Tienda Demo', 'slug' => 'tienda-demo']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'GAS-001', 'name' => 'Gaseosa', 'sale_price' => 5]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 10);

        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 2]], [['method' => 'cash', 'amount' => 9]]);

        $this->assertSame('partial', $sale->payment_status);
        $this->assertDatabaseHas('sales', ['id' => $sale->id, 'balance_due' => 1]);
    }

    public function test_sale_records_igv_included_in_the_final_price(): void
    {
        $company = Company::create(['name' => 'Tienda Demo', 'slug' => 'tienda-demo']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'GAS-002', 'name' => 'Gaseosa', 'sale_price' => 118]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 2);

        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 1]], [['method' => 'cash', 'amount' => 118]], null, null, null, 18);

        $this->assertSame('118.00', (string) $sale->total);
        $this->assertSame('18.00', (string) $sale->tax);
        $this->assertDatabaseHas('sale_items', ['sale_id' => $sale->id, 'tax' => 18]);
    }

    public function test_cash_sale_requires_open_register_and_records_cash_movement(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Tienda Demo', 'slug' => 'tienda-demo']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'GAS-003', 'name' => 'Gaseosa', 'sale_price' => 5]);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 2);

        $payload = ['warehouse_id' => $warehouse->id, 'product_id' => [$product->id], 'quantity' => [1], 'unit_price' => [5], 'payment_method' => 'cash', 'payment_amount' => 5];
        $this->actingAs($user)->withSession(['company_id' => $company->id, 'branch_id' => $branch->id])->post(route('sales.store'), $payload)->assertSessionHasErrors('payment_method');

        $register = CashRegister::create(['company_id' => $company->id, 'warehouse_id' => $warehouse->id, 'user_id' => $user->id, 'status' => 'open', 'opening_amount' => 100, 'opened_at' => now()]);
        $this->actingAs($user)->withSession(['company_id' => $company->id, 'branch_id' => $branch->id])->post(route('sales.store'), $payload)->assertRedirect();

        $this->assertDatabaseHas('cash_movements', ['cash_register_id' => $register->id, 'type' => 'sale', 'amount' => 5]);
    }

    public function test_credit_sale_cannot_exceed_customer_limit(): void
    {
        $this->expectException(ValidationException::class);
        $company = Company::create(['name' => 'Tienda Demo', 'slug' => 'tienda-demo']);
        $customer = Customer::create(['company_id' => $company->id, 'name' => 'Cliente', 'credit_limit' => 10, 'active' => true]);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'GAS-004', 'name' => 'Gaseosa', 'sale_price' => 15]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 2);

        app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 1]], [], null, $customer);
    }

    public function test_cash_payment_of_existing_balance_creates_cash_movement(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Tienda Demo', 'slug' => 'tienda-demo']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $branch = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branch->id, 'name' => 'Principal', 'code' => 'PRINCIPAL']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'GAS-005', 'name' => 'Gaseosa', 'sale_price' => 10]);
        app(InventoryService::class)->move($product, $warehouse, 'purchase', 2);
        $sale = app(SaleService::class)->create($company, $warehouse, [['product' => $product, 'quantity' => 1]], [], $user);
        $register = CashRegister::create(['company_id' => $company->id, 'warehouse_id' => $warehouse->id, 'user_id' => $user->id, 'status' => 'open', 'opening_amount' => 0, 'opened_at' => now()]);

        $this->actingAs($user)->withSession(['company_id' => $company->id, 'branch_id' => $branch->id])->post(route('accounts.sales.payment', $sale), ['amount' => 10, 'method' => 'cash'])->assertRedirect();

        $this->assertDatabaseHas('cash_movements', ['cash_register_id' => $register->id, 'sale_id' => $sale->id, 'type' => 'sale', 'amount' => 10]);
    }
}
