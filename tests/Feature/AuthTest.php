<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    private function seedCaptcha(int $answer = 7): string
    {
        $token = 'test-token-' . bin2hex(random_bytes(4));
        session()->put("captcha.$token", $answer);
        session()->save();

        return $token;
    }

    public function test_register_happy_path(): void
    {
        $token = $this->seedCaptcha(7);

        $response = $this->post('/register', [
            'name' => 'Sam Tester',
            'email' => 'sam@example.com',
            'password' => 'StrongPass1',
            'password_confirmation' => 'StrongPass1',
            'captcha_token' => $token,
            'captcha_answer' => '7',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'sam@example.com',
            'name' => 'Sam Tester',
        ]);
    }

    public function test_register_rejects_bad_math_captcha(): void
    {
        $token = $this->seedCaptcha(7);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Sam Tester',
            'email' => 'sam@example.com',
            'password' => 'StrongPass1',
            'password_confirmation' => 'StrongPass1',
            'captcha_token' => $token,
            'captcha_answer' => '99',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('captcha_answer');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'sam@example.com']);
    }

    public function test_register_rejects_weak_password(): void
    {
        $token = $this->seedCaptcha(7);

        $response = $this->from('/register')->post('/register', [
            'name' => 'Sam Tester',
            'email' => 'sam@example.com',
            'password' => 'weak',
            'password_confirmation' => 'weak',
            'captcha_token' => $token,
            'captcha_answer' => '7',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'sam@example.com']);
    }

    public function test_login_happy_path(): void
    {
        $user = User::factory()->create([
            'email' => 'jane@example.com',
            'password' => Hash::make('StrongPass1'),
        ]);

        $response = $this->post('/login', [
            'email' => 'jane@example.com',
            'password' => 'StrongPass1',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_rejects_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'jane@example.com',
            'password' => Hash::make('StrongPass1'),
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'jane@example.com',
            'password' => 'nope-nope',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_throttles_after_five_wrong_attempts(): void
    {
        User::factory()->create([
            'email' => 'jane@example.com',
            'password' => Hash::make('StrongPass1'),
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->from('/login')->post('/login', [
                'email' => 'jane@example.com',
                'password' => 'wrong-' . $i,
            ]);
        }

        // sixth attempt, even with the right password, should be blocked
        $response = $this->from('/login')->post('/login', [
            'email' => 'jane@example.com',
            'password' => 'StrongPass1',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $errors = session('errors')->getBag('default')->get('email');
        $this->assertStringContainsString('Too many tries', $errors[0]);
        $this->assertGuest();
    }

    public function test_logout_works(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }
}
