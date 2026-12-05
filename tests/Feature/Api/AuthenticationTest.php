<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_new_user(): void
    {
        $response = $this->postJson(route('api.register'), [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'password' => 'password',
        ]);

        $response->assertStatus(201);
        $response->assertJson([
            'status' => true,
            'alert' => [
                'title' => 'Registration',
                'message' => 'Registration successful',
            ],
        ]);
    }

    public function test_login_returns_token_for_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'shop@example.com',
            'password' => 'password',
        ]);

        $response = $this->postJson(route('api.login'), [
            'email' => $user->email,
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('status', true)
            ->assertJsonPath('alert.title', 'Login');

        $this->assertNotEmpty($response->json('result'));
    }

    public function test_login_rejects_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'shop@example.com',
            'password' => 'password',
        ]);

        $this->postJson(route('api.login'), [
            'email' => 'shop@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(401);
    }
}
