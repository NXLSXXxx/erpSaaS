<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Plan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class BillingTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_can_complete_a_local_mock_checkout(): void
    {
        $user = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($user, ['is_owner' => true, 'active' => true]);
        $plan = Plan::create(['name' => 'Negocio', 'slug' => 'negocio', 'monthly_price' => 59, 'features' => ['Compras'], 'active' => true]);

        $this->actingAs($user)->withSession(['company_id' => $company->id])->post(route('billing.checkout'), ['plan_id' => $plan->id])->assertRedirect(route('billing.mock-checkout'));
        $this->get(route('billing.mock-checkout'))->assertOk()->assertSee('Confirmar pago');
        $this->post(route('billing.mock-pay'))->assertRedirect(route('billing.index'));

        $this->assertDatabaseHas('subscriptions', ['company_id' => $company->id, 'plan_id' => $plan->id, 'status' => 'active', 'provider' => 'mock']);
    }

    public function test_expired_subscription_is_not_usable_and_can_be_marked_past_due(): void
    {
        Carbon::setTestNow('2026-11-03 12:00:00');
        $company = Company::create(['name' => 'Vencida', 'slug' => 'vencida']);
        $plan = Plan::create(['name' => 'Básico', 'slug' => 'basico', 'monthly_price' => 29, 'active' => true]);
        $subscription = $company->subscriptions()->create([
            'plan_id' => $plan->id,
            'status' => 'active',
            'starts_at' => now()->subMonth(),
            'ends_at' => now()->subMinute(),
        ]);

        $this->artisan('subscriptions:expire')->assertSuccessful();

        $this->assertDatabaseHas('subscriptions', ['id' => $subscription->id, 'status' => 'past_due']);
        $this->assertFalse($subscription->fresh()->isUsable());
        Carbon::setTestNow();
    }

    public function test_regular_company_user_cannot_change_the_subscription(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $company->users()->attach($owner, ['is_owner' => true, 'active' => true]);
        $company->users()->attach($member, ['is_owner' => false, 'active' => true]);
        $plan = Plan::create(['name' => 'Negocio', 'slug' => 'negocio', 'monthly_price' => 59, 'active' => true]);

        $this->actingAs($member)->withSession(['company_id' => $company->id])->post(route('billing.checkout'), ['plan_id' => $plan->id])->assertForbidden();
        $this->assertDatabaseMissing('subscriptions', ['company_id' => $company->id, 'plan_id' => $plan->id]);
    }

    public function test_signed_payment_webhook_updates_subscription_status(): void
    {
        config()->set('services.payments.webhook_secret', 'webhook-secret');
        $company = Company::create(['name' => 'Empresa', 'slug' => 'empresa']);
        $plan = Plan::create(['name' => 'Negocio', 'slug' => 'negocio', 'monthly_price' => 59, 'active' => true]);
        $subscription = $company->subscriptions()->create(['plan_id' => $plan->id, 'status' => 'active', 'provider' => 'culqi', 'provider_subscription_id' => 'sub_123', 'starts_at' => now()]);
        $payload = json_encode(['provider_subscription_id' => 'sub_123', 'status' => 'past_due']);
        $signature = hash_hmac('sha256', $payload, 'webhook-secret');

        $this->postJson(route('webhooks.payments'), json_decode($payload, true), ['X-Webhook-Signature' => $signature])->assertOk()->assertJson(['received' => true]);
        $this->assertDatabaseHas('subscriptions', ['id' => $subscription->id, 'status' => 'past_due']);
    }

    public function test_payment_webhook_rejects_invalid_signature(): void
    {
        config()->set('services.payments.webhook_secret', 'webhook-secret');

        $this->postJson(route('webhooks.payments'), ['provider_subscription_id' => 'sub_123', 'status' => 'active'], ['X-Webhook-Signature' => 'invalid'])->assertUnauthorized();
    }
}
