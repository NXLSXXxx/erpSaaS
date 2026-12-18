<?php

namespace Database\Seeders;

use App\Models\Branch;
use App\Models\Category;
use App\Models\Company;
use App\Models\Customer;
use App\Models\Permission;
use App\Models\Plan;
use App\Models\Product;
use App\Models\Role;
use App\Models\StockBalance;
use App\Models\Subscription;
use App\Models\Supplier;
use App\Models\Unit;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\CompanyRoleService;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $plans = collect([
            ['name' => 'Básico', 'slug' => 'basico', 'description' => 'Para empezar a vender en un solo local.', 'monthly_price' => 29, 'features' => ['Ventas e inventario'], 'max_users' => 1, 'max_branches' => 1],
            ['name' => 'Negocio', 'slug' => 'negocio', 'description' => 'Para negocios que necesitan controlar compras y clientes.', 'monthly_price' => 59, 'features' => ['Ventas e inventario', 'Compras', 'Clientes', 'Reportes'], 'max_users' => 5, 'max_branches' => 3],
            ['name' => 'Empresa', 'slug' => 'empresa', 'description' => 'Para operaciones con varias sedes y funciones avanzadas.', 'monthly_price' => 99, 'features' => ['Todo Negocio', 'Sucursales múltiples', 'Facturación electrónica', 'Conciliación bancaria'], 'max_users' => null, 'max_branches' => 999],
        ])->mapWithKeys(fn (array $plan) => [$plan['slug'] => Plan::updateOrCreate(['slug' => $plan['slug']], $plan)]);

        $permissionDefinitions = [
            ['name' => 'Ver dashboard', 'slug' => 'dashboard.view', 'module' => 'dashboard'],
            ['name' => 'Gestionar empresas', 'slug' => 'companies.manage', 'module' => 'administracion'],
            ['name' => 'Gestionar usuarios', 'slug' => 'users.manage', 'module' => 'administracion'],
            ['name' => 'Gestionar productos', 'slug' => 'products.manage', 'module' => 'inventario'],
            ['name' => 'Registrar ventas', 'slug' => 'sales.create', 'module' => 'ventas'],
            ['name' => 'Gestionar compras', 'slug' => 'purchases.manage', 'module' => 'compras'],
            ['name' => 'Gestionar clientes', 'slug' => 'customers.manage', 'module' => 'clientes'],
            ['name' => 'Gestionar leads', 'slug' => 'leads.manage', 'module' => 'crm'],
            ['name' => 'Gestionar proveedores', 'slug' => 'suppliers.manage', 'module' => 'compras'],
        ];
        $permissions = collect($permissionDefinitions)->mapWithKeys(fn (array $permission) => [$permission['slug'] => Permission::updateOrCreate(['slug' => $permission['slug']], $permission)]);

        $user = User::firstOrCreate(['email' => 'admin@erpperu.test'], ['name' => 'Administrador', 'password' => 'password']);
        $user->update(['is_platform_admin' => true]);
        $company = Company::firstOrCreate(['slug' => 'empresa-demo'], ['name' => 'Empresa Demo', 'legal_name' => 'Empresa Demo S.A.C.']);
        app(CompanyRoleService::class)->provision($company);
        $role = Role::where('company_id', $company->id)->where('slug', 'administrador')->firstOrFail();
        $role->permissions()->sync($permissions->pluck('id'));
        $company->users()->syncWithoutDetaching([$user->id => ['role_id' => $role->id, 'is_owner' => true, 'active' => true]]);
        Subscription::updateOrCreate(['company_id' => $company->id], ['plan_id' => $plans['basico']->id, 'status' => 'trialing', 'starts_at' => Carbon::now(), 'trial_ends_at' => Carbon::now()->addDays(14)]);

        $branch = Branch::firstOrCreate(['company_id' => $company->id, 'code' => 'CENTRAL'], ['name' => 'Sucursal Central', 'is_main' => true]);
        $warehouse = Warehouse::firstOrCreate(['company_id' => $company->id, 'code' => 'PRINCIPAL'], ['branch_id' => $branch->id, 'name' => 'Almacén Principal', 'is_default' => true]);
        $unit = Unit::firstOrCreate(['company_id' => $company->id, 'abbreviation' => 'UND'], ['name' => 'Unidad']);
        $category = Category::firstOrCreate(['company_id' => $company->id, 'slug' => 'abarrotes'], ['name' => 'Abarrotes']);
        $products = collect([
            ['sku' => 'ARR-001', 'name' => 'Arroz extra 1 kg', 'purchase_price' => 3.20, 'sale_price' => 4.50, 'min_stock' => 5],
            ['sku' => 'AZU-001', 'name' => 'Azúcar rubia 1 kg', 'purchase_price' => 3.00, 'sale_price' => 4.20, 'min_stock' => 5],
            ['sku' => 'GAS-001', 'name' => 'Gaseosa personal', 'purchase_price' => 2.50, 'sale_price' => 4.00, 'min_stock' => 10],
        ])->map(fn (array $product) => Product::updateOrCreate(['company_id' => $company->id, 'sku' => $product['sku']], $product + ['category_id' => $category->id, 'unit_id' => $unit->id]));
        foreach ($products as $product) {
            StockBalance::updateOrCreate(['company_id' => $company->id, 'warehouse_id' => $warehouse->id, 'product_id' => $product->id], ['quantity' => 50, 'reserved_quantity' => 0, 'last_movement_at' => Carbon::now()]);
        }
        Supplier::firstOrCreate(['company_id' => $company->id, 'name' => 'Proveedor Demo']);
        Customer::firstOrCreate(['company_id' => $company->id, 'name' => 'Cliente Demo'], ['document_type' => 'DNI', 'document_number' => '70000000']);
    }
}
