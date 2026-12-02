<?php

namespace Tests\Feature\Settings;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AppearanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_appearance_settings(): void
    {
        $this->get(route('appearance.edit'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_choose_a_theme_in_appearance_settings(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('appearance.edit'))
            ->assertOk()
            ->assertSee('Appearance')
            ->assertSee(route('appearance.edit'))
            ->assertSee('data-appearance-option="light"', false)
            ->assertSee('data-appearance-option="dark"', false)
            ->assertSee('data-appearance-option="system"', false);
    }
}
