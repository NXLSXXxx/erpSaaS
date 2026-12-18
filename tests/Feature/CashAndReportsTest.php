<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use App\Models\Warehouse;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CashAndReportsTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_open_close_cash_and_view_reports(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Demo', 'slug' => 'demo']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $warehouse = Warehouse::create(['company_id' => $company->id, 'name' => 'Principal', 'code' => 'P']);

        $this->actingAs($user)->withSession(['company_id' => $company->id])->get(route('reports.index'))->assertOk();
        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('cash.open'), ['warehouse_id' => $warehouse->id, 'opening_amount' => 100])->assertRedirect();
        $cash = $company->cashRegisters()->first();
        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('cash.close', $cash), ['closing_amount' => 120])->assertRedirect();
        $this->assertDatabaseHas('cash_registers', ['id' => $cash->id, 'status' => 'closed']);
        $this->assertDatabaseHas('cash_registers', ['id' => $cash->id, 'expected_closing_amount' => 100, 'difference_amount' => 20]);
    }

    public function test_reports_can_be_exported_as_csv(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Export Demo', 'slug' => 'export-demo']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);

        $response = $this->actingAs($user)->withSession(['company_id' => $company->id])->get(route('reports.export', ['type' => 'expenses']));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
    }

    public function test_sales_export_includes_subtotal_and_tax_columns(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Export Demo', 'slug' => 'export-demo']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);

        $response = $this->actingAs($user)->withSession(['company_id' => $company->id])->get(route('reports.export', ['type' => 'sales']));

        $response->assertOk();
        $this->assertStringContainsString('Subtotal', $response->streamedContent());
        $this->assertStringContainsString('IGV', $response->streamedContent());
    }
}
