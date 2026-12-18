<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Product;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\InventoryService;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class BranchIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_sales_history_only_shows_the_active_branch(): void
    {
        $user = User::factory()->create(['password' => Hash::make('secret')]);
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $branchA = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $branchB = Branch::create(['company_id' => $company->id, 'name' => 'Norte', 'code' => 'NORTE']);
        $warehouseA = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branchA->id, 'name' => 'Almacén Centro', 'code' => 'A']);
        $warehouseB = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branchB->id, 'name' => 'Almacén Norte', 'code' => 'B']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-1', 'name' => 'Producto', 'sale_price' => 10]);
        $inventory = app(InventoryService::class);
        $inventory->move($product, $warehouseA, 'purchase', 5);
        $inventory->move($product, $warehouseB, 'purchase', 5);
        $saleA = app(SaleService::class)->create($company, $warehouseA, [['product' => $product, 'quantity' => 1]], [['method' => 'cash', 'amount' => 10]]);
        $saleB = app(SaleService::class)->create($company, $warehouseB, [['product' => $product, 'quantity' => 1]], [['method' => 'cash', 'amount' => 10]]);

        $response = $this->actingAs($user)->withSession(['company_id' => $company->id, 'branch_id' => $branchA->id])->get(route('sales.index'));
        $response->assertOk()->assertSee($saleA->number)->assertDontSee($saleB->number);

        $response = $this->withSession(['company_id' => $company->id, 'branch_id' => $branchB->id])->get(route('sales.index'));
        $response->assertOk()->assertSee($saleB->number)->assertDontSee($saleA->number);
    }

    public function test_sales_store_rejects_a_warehouse_from_another_branch(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $branchA = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $branchB = Branch::create(['company_id' => $company->id, 'name' => 'Norte', 'code' => 'NORTE']);
        $warehouseB = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branchB->id, 'name' => 'Almacén Norte', 'code' => 'B']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-1', 'name' => 'Producto', 'sale_price' => 10]);

        $this->actingAs($user)->withSession(['company_id' => $company->id, 'branch_id' => $branchA->id])->post(route('sales.store'), [
            'warehouse_id' => $warehouseB->id,
            'product_id' => [$product->id],
            'quantity' => [1],
            'unit_price' => [10],
            'payment_method' => 'cash',
            'payment_amount' => 10,
        ])->assertNotFound();
    }

    public function test_user_assigned_to_one_branch_cannot_switch_to_another(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($user, ['is_owner' => false, 'active' => true]);
        $branchA = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $branchB = Branch::create(['company_id' => $company->id, 'name' => 'Norte', 'code' => 'NORTE']);
        $company->users()->updateExistingPivot($user->id, ['branch_id' => $branchA->id]);

        $this->actingAs($user)->withSession(['company_id' => $company->id, 'branch_id' => $branchA->id])->post(route('branch-context.switch'), ['branch_id' => $branchB->id])->assertForbidden();
        $this->assertSame($branchA->id, session('branch_id'));
    }

    public function test_accounts_only_show_saldos_from_active_branch(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $branchA = Branch::create(['company_id' => $company->id, 'name' => 'Centro', 'code' => 'CENTRO', 'is_main' => true]);
        $branchB = Branch::create(['company_id' => $company->id, 'name' => 'Norte', 'code' => 'NORTE']);
        $warehouseA = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branchA->id, 'name' => 'Almacén Centro', 'code' => 'A']);
        $warehouseB = Warehouse::create(['company_id' => $company->id, 'branch_id' => $branchB->id, 'name' => 'Almacén Norte', 'code' => 'B']);
        $product = Product::create(['company_id' => $company->id, 'sku' => 'P-6', 'name' => 'Producto', 'sale_price' => 10]);
        app(InventoryService::class)->move($product, $warehouseA, 'purchase', 2);
        app(InventoryService::class)->move($product, $warehouseB, 'purchase', 2);
        $saleA = app(SaleService::class)->create($company, $warehouseA, [['product' => $product, 'quantity' => 1]], [], $user);
        $saleB = app(SaleService::class)->create($company, $warehouseB, [['product' => $product, 'quantity' => 1]], [], $user);

        $this->actingAs($user)->withSession(['company_id' => $company->id, 'branch_id' => $branchA->id])->get(route('accounts.index'))->assertOk()->assertSee($saleA->number)->assertDontSee($saleB->number);
    }
}
