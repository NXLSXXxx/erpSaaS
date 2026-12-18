<?php

namespace Tests\Feature;

use App\Models\Branch;
use App\Models\Company;
use App\Models\Permission;
use App\Models\Plan;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_owner_can_create_a_company_with_initial_branch_and_warehouse(): void
    {
        $user = User::factory()->create(['is_platform_admin' => true]);
        $company = Company::create(['name' => 'Empresa Actual', 'slug' => 'empresa-actual']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);

        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('companies.store'), [
            'name' => 'Nueva Empresa SAC',
            'legal_name' => 'Nueva Empresa SAC',
            'tax_id' => '20123456789',
            'email' => 'admin@nuevaempresa.test',
            'phone' => '999888777',
        ])->assertRedirect(route('dashboard'));

        $created = Company::where('name', 'Nueva Empresa SAC')->firstOrFail();
        $branch = Branch::where('company_id', $created->id)->firstOrFail();

        $this->assertDatabaseHas('company_users', ['company_id' => $created->id, 'user_id' => $user->id, 'is_owner' => 1, 'active' => 1]);
        $this->assertDatabaseHas('warehouses', ['company_id' => $created->id, 'branch_id' => $branch->id, 'is_default' => 1]);
        $this->assertSame(18, $created->settings()->where('key', 'tax')->firstOrFail()->value['igv_rate']);
        $this->assertSame('F001', $created->settings()->where('key', 'documents')->firstOrFail()->value['invoice_series']);
        $this->assertDatabaseHas('roles', ['company_id' => $created->id, 'slug' => 'vendedor']);
        $this->assertSame($created->id, session('company_id'));
        $this->assertSame($branch->id, session('branch_id'));
    }

    public function test_user_can_switch_only_to_an_associated_active_company(): void
    {
        $user = User::factory()->create();
        $companyA = Company::create(['name' => 'Empresa A', 'slug' => 'empresa-a']);
        $companyB = Company::create(['name' => 'Empresa B', 'slug' => 'empresa-b']);
        $companyC = Company::create(['name' => 'Empresa C', 'slug' => 'empresa-c']);
        $user->companies()->attach($companyA, ['is_owner' => true, 'active' => true]);
        $user->companies()->attach($companyB, ['is_owner' => false, 'active' => true]);
        $branchB = Branch::create(['company_id' => $companyB->id, 'name' => 'Principal', 'code' => 'PRINCIPAL', 'is_main' => true]);

        $this->actingAs($user)->withSession(['company_id' => $companyA->id])->post(route('company-context.switch'), ['company_id' => $companyB->id])->assertRedirect();
        $this->assertSame($companyB->id, session('company_id'));
        $this->assertSame($branchB->id, session('branch_id'));

        $this->post(route('company-context.switch'), ['company_id' => $companyC->id])->assertNotFound();
        $this->assertSame($companyB->id, session('company_id'));
    }

    public function test_company_settings_are_saved_only_for_the_active_company(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);

        $this->actingAs($user)->withSession(['company_id' => $company->id])->put(route('company-settings.update'), [
            'name' => 'Empresa Actualizada',
            'legal_name' => 'Empresa Actualizada SAC',
            'tax_id' => '20987654321',
            'email' => 'contacto@empresa.test',
            'phone' => '999111222',
            'currency' => 'PEN',
            'timezone' => 'America/Lima',
            'igv_rate' => 18,
            'invoice_series' => 'F002',
            'receipt_series' => 'B002',
        ])->assertRedirect();

        $this->assertDatabaseHas('companies', ['id' => $company->id, 'name' => 'Empresa Actualizada', 'tax_id' => '20987654321']);
        $this->assertDatabaseHas('settings', ['company_id' => $company->id, 'key' => 'documents']);
        $this->assertSame('F002', $company->settings()->where('key', 'documents')->firstOrFail()->value['invoice_series']);
    }

    public function test_public_registration_creates_the_owner_and_company(): void
    {
        $plan = Plan::create(['name' => 'Básico', 'slug' => 'basico', 'monthly_price' => 29, 'active' => true]);
        $this->post(route('register.store'), [
            'name' => 'Ana Empresa',
            'email' => 'ana@empresa.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'company_name' => 'Empresa Ana SAC',
            'legal_name' => 'Empresa Ana SAC',
            'tax_id' => '20111111111',
            'plan_id' => $plan->id,
        ])->assertRedirect(route('login'));

        $this->assertGuest();
        $this->assertDatabaseHas('companies', ['name' => 'Empresa Ana SAC']);
        $this->assertDatabaseHas('subscriptions', ['plan_id' => $plan->id, 'status' => 'pending']);
        $this->assertDatabaseCount('branches', 1);
        $this->assertDatabaseCount('warehouses', 1);
        $registered = Company::where('name', 'Empresa Ana SAC')->firstOrFail();
        $this->assertSame(18, $registered->settings()->where('key', 'tax')->firstOrFail()->value['igv_rate']);
        $this->assertSame('B001', $registered->settings()->where('key', 'documents')->firstOrFail()->value['receipt_series']);
        $this->assertDatabaseHas('roles', ['company_id' => $registered->id, 'slug' => 'compras']);
    }

    public function test_regular_company_user_cannot_create_platform_companies(): void
    {
        $user = User::factory()->create(['is_platform_admin' => false]);
        $company = Company::create(['name' => 'Empresa Actual', 'slug' => 'empresa-actual']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);

        $this->actingAs($user)->get(route('companies.create'))->assertForbidden();
        $this->actingAs($user)->post(route('companies.store'), ['name' => 'No Permitida'])->assertForbidden();
    }

    public function test_deactivated_company_membership_cannot_use_an_old_session_context(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($user, ['is_owner' => false, 'active' => false]);

        $this->actingAs($user)->withSession(['company_id' => $company->id])->get(route('dashboard'))->assertForbidden();
    }

    public function test_existing_user_can_be_linked_to_another_company_without_resetting_password(): void
    {
        $owner = User::factory()->create();
        $existing = User::factory()->create(['email' => 'colaborador@empresa.test']);
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($owner, ['is_owner' => true, 'active' => true]);

        $this->actingAs($owner)->withSession(['company_id' => $company->id])->post(route('company-users.store'), [
            'email' => $existing->email,
            'role_id' => null,
            'branch_id' => null,
        ])->assertRedirect();

        $this->assertDatabaseHas('company_users', ['company_id' => $company->id, 'user_id' => $existing->id, 'active' => 1]);
    }

    public function test_company_owner_cannot_be_deactivated(): void
    {
        $owner = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($owner, ['is_owner' => true, 'active' => true]);

        $this->actingAs($owner)->withSession(['company_id' => $company->id])->put(route('company-users.update', $owner), ['active' => 0])->assertRedirect();

        $this->assertDatabaseHas('company_users', ['company_id' => $company->id, 'user_id' => $owner->id, 'active' => 1]);
    }

    public function test_owner_can_create_role_with_company_permissions(): void
    {
        $owner = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($owner, ['is_owner' => true, 'active' => true]);
        $permission = Permission::create(['name' => 'Registrar ventas', 'slug' => 'sales.create', 'module' => 'ventas']);

        $this->actingAs($owner)->withSession(['company_id' => $company->id])->post(route('roles.store'), ['name' => 'Vendedor', 'description' => 'Opera el POS', 'permission_ids' => [$permission->id]])->assertRedirect();

        $role = Role::where('company_id', $company->id)->where('name', 'Vendedor')->firstOrFail();
        $this->assertTrue($role->permissions()->whereKey($permission->id)->exists());
    }

    public function test_role_with_assigned_users_cannot_be_deleted(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($owner, ['is_owner' => true, 'active' => true]);
        $role = $company->roles()->create(['name' => 'Vendedor', 'slug' => 'vendedor']);
        $company->users()->attach($member, ['role_id' => $role->id, 'is_owner' => false, 'active' => true]);

        $this->actingAs($owner)->withSession(['company_id' => $company->id])->delete(route('roles.destroy', $role))->assertRedirect();

        $this->assertDatabaseHas('roles', ['id' => $role->id]);
    }
}
