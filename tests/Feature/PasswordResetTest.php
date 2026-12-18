<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_request_and_complete_password_reset(): void
    {
        $user = User::factory()->create(['email' => 'usuario@empresa.test', 'password' => 'password-old']);

        $this->get(route('password.request'))->assertOk();
        $this->post(route('password.email'), ['email' => $user->email])->assertRedirect();

        $token = Password::broker()->createToken($user);
        $this->post(route('password.update'), ['token' => $token, 'email' => $user->email, 'password' => 'password-new', 'password_confirmation' => 'password-new'])->assertRedirect(route('login'));

        $this->assertTrue(Hash::check('password-new', $user->fresh()->password));
    }

    public function test_invalid_password_reset_token_is_rejected(): void
    {
        $user = User::factory()->create(['email' => 'usuario@empresa.test']);

        $this->post(route('password.update'), ['token' => 'invalid', 'email' => $user->email, 'password' => 'password-new', 'password_confirmation' => 'password-new'])->assertRedirect()->assertSessionHasErrors('email');
    }
}
