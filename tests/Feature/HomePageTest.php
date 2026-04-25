<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_for_guest_with_cta_buttons(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('create an account', escape: false);
        $response->assertSee('i already have one', escape: false);
        $response->assertDontSee('go to dashboard', escape: false);
    }

    public function test_home_shows_go_to_dashboard_for_authed_user(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get('/');

        $response->assertStatus(200);
        $response->assertSee('go to dashboard', escape: false);
        $response->assertDontSee('create an account', escape: false);
    }
}
