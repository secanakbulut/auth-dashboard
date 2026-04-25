<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_redirected_to_login(): void
    {
        $response = $this->get('/dashboard');

        $response->assertRedirect('/login');
    }

    public function test_authed_user_sees_dashboard_with_their_name(): void
    {
        $user = User::factory()->create(['name' => 'Marie Curie']);

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('hi Marie Curie', escape: false);
    }

    public function test_number_insights_widget_renders_correct_value(): void
    {
        $user = User::factory()->create();
        $expected = $user->id + (int) date('j');

        $response = $this->actingAs($user)->get('/dashboard');

        $response->assertStatus(200);
        $response->assertSee('number of the day: ' . $expected, escape: false);
    }
}
