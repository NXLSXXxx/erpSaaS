<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LeadsTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_owner_can_view_and_update_web_leads(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'TRAMADO Studio', 'slug' => 'tramad-studio']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $lead = Lead::create(['company_id' => $company->id, 'name' => 'Ana Torres', 'email' => 'ana@example.com', 'status' => 'new']);

        $this->actingAs($user)->withSession(['company_id' => $company->id])
            ->get(route('leads.index'))
            ->assertOk()
            ->assertSee('Ana Torres');

        $this->actingAs($user)->withSession(['company_id' => $company->id])
            ->patch(route('leads.status', $lead), ['status' => 'contacted'])
            ->assertRedirect();

        $this->assertDatabaseHas('leads', ['id' => $lead->id, 'status' => 'contacted']);
    }
}
