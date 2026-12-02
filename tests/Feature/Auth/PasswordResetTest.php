<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_the_password_reset_form(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'))
            ->assertSee('Forgot password?');

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Enter your email address');
    }

    public function test_reset_link_request_is_generic_and_notifies_an_existing_user(): void
    {
        Notification::fake();
        $user = User::factory()->create(['email' => 'taylor@example.com']);
        $message = 'If an account exists for that email address, we will send a password reset link.';

        $knownEmailResponse = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => strtoupper($user->email)]);

        $knownEmailResponse
            ->assertRedirectBack()
            ->assertSessionHas('status', $message);
        Notification::assertSentTo($user, ResetPassword::class);
        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee($message);

        $unknownEmailResponse = $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'unknown@example.com']);

        $unknownEmailResponse
            ->assertRedirectBack()
            ->assertSessionHas('status', $message);
        Notification::assertCount(1);
    }

    public function test_user_can_reset_their_password_with_a_valid_token(): void
    {
        $user = User::factory()->create(['email' => 'taylor@example.com']);
        $token = Password::createToken($user);

        $this->get(route('password.reset', [
            'token' => $token,
            'email' => $user->email,
        ]))
            ->assertOk()
            ->assertSee('Set a new password');

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => strtoupper($user->email),
            'password' => 'a-new-secure-password',
            'password_confirmation' => 'a-new-secure-password',
        ]);

        $response
            ->assertRedirect(route('login'))
            ->assertSessionHas('status', 'Your password has been reset. You can now log in.');
        $this->assertTrue(Hash::check('a-new-secure-password', $user->fresh()->password));
        $this->assertDatabaseMissing('password_reset_tokens', ['email' => $user->email]);
    }

    public function test_invalid_reset_token_does_not_change_the_password(): void
    {
        $user = User::factory()->create([
            'email' => 'taylor@example.com',
            'password' => 'the-current-password',
        ]);

        $response = $this->from(route('password.reset', [
            'token' => 'invalid-token',
            'email' => $user->email,
        ]))->post(route('password.update'), [
            'token' => 'invalid-token',
            'email' => $user->email,
            'password' => 'a-new-secure-password',
            'password_confirmation' => 'a-new-secure-password',
        ]);

        $response->assertRedirectBackWithErrors([
            'email' => 'This password reset link is invalid or has expired.',
        ]);
        $this->assertTrue(Hash::check('the-current-password', $user->fresh()->password));
    }

    public function test_reset_link_request_validates_the_email_address(): void
    {
        $this->post(route('password.email'), ['email' => 'not-an-email'])
            ->assertSessionHasErrors('email');
    }
}
