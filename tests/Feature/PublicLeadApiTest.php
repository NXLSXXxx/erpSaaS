<?php

namespace Tests\Feature;

use App\Models\Company;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicLeadApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_frontend_can_create_a_lead_for_an_active_company(): void
    {
        $company = Company::create([
            'name' => 'TRAMADO Studio',
            'slug' => 'tramad-studio',
            'active' => true,
        ]);

        $response = $this->postJson(route('api.v1.public-leads.store', $company), [
            'name' => 'Ana Torres',
            'email' => 'ana@example.com',
            'phone' => '999888777',
            'service' => 'Diseño de proyecto',
            'project_type' => 'Vivienda',
            'message' => 'Necesito una primera evaluacion.',
        ]);

        $response->assertCreated()
            ->assertJsonPath('message', 'Solicitud recibida. Nos pondremos en contacto contigo.');

        $this->assertDatabaseHas('leads', [
            'company_id' => $company->id,
            'email' => 'ana@example.com',
            'status' => 'new',
            'source' => 'website',
        ]);
    }

    public function test_public_lead_endpoint_returns_cors_headers_for_configured_frontend(): void
    {
        config(['cors.allowed_origins' => ['http://localhost:3000']]);

        $response = $this->options('/api/v1/companies/demo/leads', [
            'Origin' => 'http://localhost:3000',
            'Access-Control-Request-Method' => 'POST',
        ]);

        $response->assertOk()
            ->assertHeader('access-control-allow-origin', 'http://localhost:3000');
    }

    public function test_public_frontend_rejects_invalid_lead_data(): void
    {
        $company = Company::create([
            'name' => 'TRAMADO Studio',
            'slug' => 'tramad-studio',
            'active' => true,
        ]);

        $this->postJson(route('api.v1.public-leads.store', $company), [
            'name' => '',
            'email' => 'not-an-email',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'email']);
    }

    public function test_public_frontend_cannot_submit_to_an_inactive_company(): void
    {
        $company = Company::create([
            'name' => 'Empresa inactiva',
            'slug' => 'empresa-inactiva',
            'active' => false,
        ]);

        $this->postJson(route('api.v1.public-leads.store', $company), [
            'name' => 'Ana Torres',
            'email' => 'ana@example.com',
        ])->assertNotFound();
    }
}
