<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_a_visitor_can_register_and_gets_the_user_role(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Asha Reader',
            'email' => 'asha@example.com',
            'password' => 'password123',
        ]);

        $response->assertOk()
            ->assertJsonStructure(['token', 'user' => ['id', 'name', 'email', 'role']])
            ->assertJsonPath('user.role.name', 'user');

        $this->assertDatabaseHas('users', ['email' => 'asha@example.com']);
    }

    public function test_registration_validates_input(): void
    {
        User::factory()->create(['email' => 'taken@example.com', 'role_id' => 2]);

        $this->postJson('/api/register', [
            'name' => '',
            'email' => 'taken@example.com',
            'password' => 'short',
        ])->assertUnprocessable()->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_a_user_can_log_in_with_correct_credentials(): void
    {
        User::factory()->create(['email' => 'asha@example.com', 'role_id' => 2]);

        $this->postJson('/api/login', ['email' => 'asha@example.com', 'password' => 'password'])
            ->assertOk()
            ->assertJsonStructure(['token']);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create(['email' => 'asha@example.com', 'role_id' => 2]);

        $this->postJson('/api/login', ['email' => 'asha@example.com', 'password' => 'wrong-password'])
            ->assertUnauthorized()
            ->assertJsonPath('message', 'Invalid credentials');
    }

    public function test_protected_routes_require_a_token(): void
    {
        $this->getJson('/api/me')->assertUnauthorized();
        $this->getJson('/api/user/unseen-blogs')->assertUnauthorized();
        $this->getJson('/api/admin/dashboard')->assertUnauthorized();
    }

    public function test_me_returns_the_authenticated_user_with_role(): void
    {
        $token = $this->postJson('/api/register', [
            'name' => 'Asha Reader',
            'email' => 'asha@example.com',
            'password' => 'password123',
        ])->json('token');

        $this->withToken($token)->getJson('/api/me')
            ->assertOk()
            ->assertJsonPath('email', 'asha@example.com')
            ->assertJsonPath('role.name', 'user');
    }
}
