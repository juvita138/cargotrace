<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_view_login_page(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Sign In to Dashboard');
        $response->assertSee('Create an account');
        $response->assertSee('autocomplete="username"', false);
        $response->assertSee('aria-label="Show password"', false);
        $response->assertSee('togglePasswordFieldVisibility()', false);
        $response->assertDontSee('admin@cargotrace.test');
        $response->assertDontSee('password123');
        $response->assertDontSee('fillAndSubmit');
    }

    public function test_home_page_redirects_guests_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_guest_can_view_registration_page(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Create your account');
    }

    public function test_customer_can_create_an_account_without_assigning_a_privileged_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'New Customer',
            'email' => 'new-customer@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'secure-password',
            'role' => 'admin',
        ]);

        $response->assertRedirect('/login');
        $this->assertGuest();
        $this->assertDatabaseHas('users', [
            'name' => 'New Customer',
            'email' => 'new-customer@example.com',
            'role' => 'customer',
        ]);
    }

    public function test_registration_requires_matching_password_confirmation(): void
    {
        $this->from('/register')->post('/register', [
            'name' => 'New Customer',
            'email' => 'new-customer@example.com',
            'password' => 'secure-password',
            'password_confirmation' => 'different-password',
        ])->assertRedirect('/register')->assertSessionHasErrors('password');

        $this->assertDatabaseMissing('users', ['email' => 'new-customer@example.com']);
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'operator@cargotrace.test',
            'password' => Hash::make('password123'),
            'role' => 'operator',
        ]);

        $response = $this->post('/login', [
            'email' => 'operator@cargotrace.test',
            'password' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'user@cargotrace.test',
            'password' => Hash::make('correct-password'),
        ]);

        $response = $this->post('/login', [
            'email' => 'user@cargotrace.test',
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_unauthenticated_user_cannot_access_shipments(): void
    {
        $response = $this->get('/shipments');
        $response->assertRedirect('/login');
    }

    public function test_api_login_returns_sanctum_token(): void
    {
        $user = User::factory()->create([
            'email' => 'api_user@cargotrace.test',
            'password' => Hash::make('secret123'),
            'role' => 'customer',
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'api_user@cargotrace.test',
            'password' => 'secret123',
        ]);

        $response->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => ['id', 'email', 'name', 'role'],
                    'token',
                    'token_type',
                ],
            ]);
    }

    public function test_api_login_with_invalid_credentials_returns_401(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'nonexistent@cargotrace.test',
            'password' => 'wrong',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
            ]);
    }
}
