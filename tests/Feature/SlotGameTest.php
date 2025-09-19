<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Setting;

class SlotGameTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_registration(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'phone_number' => '01712345678',
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ]);

        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'user',
                        'token',
                        'token_type',
                        'expires_in'
                    ]
                ]);
    }

    public function test_user_login(): void
    {
        // Create a user first
        $user = User::create([
            'name' => 'Test User',
            'phone_number' => '01712345678',
            'password' => bcrypt('password123'),
            'role' => 'player',
            'balance' => 1000
        ]);

        $response = $this->postJson('/api/login', [
            'phone_number' => '01712345678',
            'password' => 'password123'
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'user',
                        'token',
                        'token_type',
                        'expires_in'
                    ]
                ]);
    }

    public function test_slot_spin(): void
    {
        // Create a user
        $user = User::create([
            'name' => 'Test User',
            'phone_number' => '01712345678',
            'password' => bcrypt('password123'),
            'role' => 'player',
            'balance' => 1000
        ]);

        // Login to get token
        $loginResponse = $this->postJson('/api/login', [
            'phone_number' => '01712345678',
            'password' => 'password123'
        ]);

        $token = $loginResponse->json('data.token');

        // Test spin
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json'
        ])->postJson('/api/spin', [
            'bet_amount' => 10
        ]);

        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'spin_result',
                        'win_amount',
                        'multiplier',
                        'is_bonus',
                        'new_balance',
                        'bet_amount'
                    ]
                ]);
    }

    public function test_game_settings_initialization(): void
    {
        // Run the seeder
        $this->seed(\Database\Seeders\GameSettingsSeeder::class);

        // Check if settings are created
        $this->assertDatabaseHas('settings', [
            'key' => 'reels'
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'symbols'
        ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'payouts'
        ]);
    }

    public function test_admin_user_creation(): void
    {
        // Run the seeder
        $this->seed(\Database\Seeders\GameSettingsSeeder::class);

        // Check if admin user is created
        $this->assertDatabaseHas('users', [
            'phone_number' => '01700000000',
            'role' => 'admin'
        ]);

        // Check if test player is created
        $this->assertDatabaseHas('users', [
            'phone_number' => '01711111111',
            'role' => 'player'
        ]);
    }

    public function test_phone_number_validation(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'phone_number' => '123456789', // Invalid format
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ]);

        $response->assertStatus(422)
                ->assertJsonValidationErrors(['phone_number']);
    }

    public function test_insufficient_balance_spin(): void
    {
        // Create a user with no balance
        $user = User::create([
            'name' => 'Test User',
            'phone_number' => '01712345678',
            'password' => bcrypt('password123'),
            'role' => 'player',
            'balance' => 0
        ]);

        // Login to get token
        $loginResponse = $this->postJson('/api/login', [
            'phone_number' => '01712345678',
            'password' => 'password123'
        ]);

        $token = $loginResponse->json('data.token');

        // Try to spin with insufficient balance
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json'
        ])->postJson('/api/spin', [
            'bet_amount' => 10
        ]);

        $response->assertStatus(400)
                ->assertJson([
                    'success' => false,
                    'message' => 'Insufficient balance'
                ]);
    }
}
