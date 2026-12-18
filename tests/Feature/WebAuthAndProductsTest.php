<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class WebAuthAndProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_and_create_product(): void
    {
        $user = User::factory()->create(['email' => 'owner@example.test', 'password' => Hash::make('secret')]);
        $company = Company::create(['name' => 'Mi Bodega', 'slug' => 'mi-bodega']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);

        $this->post(route('login.store'), ['email' => 'owner@example.test', 'password' => 'secret'])->assertRedirect(route('dashboard'));
        $this->post(route('products.store'), ['name' => 'Arroz', 'sku' => 'ARR-001', 'sale_price' => 4.50])->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['company_id' => $company->id, 'sku' => 'ARR-001']);
    }

    public function test_product_routes_require_authentication(): void
    {
        $this->get(route('products.index'))->assertRedirect(route('login'));
    }
}
