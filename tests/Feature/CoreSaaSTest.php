<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoreSaaSTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_belong_to_multiple_companies(): void
    {
        $user = User::factory()->create();
        $first = Company::create(['name' => 'Primera', 'slug' => 'primera']);
        $second = Company::create(['name' => 'Segunda', 'slug' => 'segunda']);

        $user->companies()->attach($first, ['is_owner' => true]);
        $user->companies()->attach($second, ['is_owner' => false]);

        $this->assertCount(2, $user->fresh()->companies);
        $this->assertTrue($user->fresh()->companies->contains('slug', 'primera'));
        $this->assertTrue($user->fresh()->companies->contains('slug', 'segunda'));
    }

    public function test_company_data_is_isolated_by_relationship(): void
    {
        $first = Company::create(['name' => 'Primera', 'slug' => 'primera']);
        $second = Company::create(['name' => 'Segunda', 'slug' => 'segunda']);

        $first->settings()->create(['key' => 'business_type', 'value' => ['value' => 'bodega']]);

        $this->assertCount(1, $first->settings);
        $this->assertCount(0, $second->settings);
    }
}
