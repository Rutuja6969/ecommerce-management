<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_login(): void
    {
        User::factory()->create([
            'email' => 'customer@example.com',
            'password' => bcrypt('Password@123'),
            'role' => 'customer',
        ]);

        $response = $this->postJson('/api/v1/login', [
            'email' => 'customer@example.com',
            'password' => 'Password@123',
        ]);

        $response->assertStatus(200);
    }

    public function test_guest_cannot_access_profile(): void
    {
        $response = $this->getJson('/api/v1/profile');

        $response->assertStatus(401);
    }

    public function test_customer_can_access_profile(): void
    {
        $user = User::factory()->create([
            'role' => 'customer',
        ]);

        $this->actingAs($user, 'sanctum')
           ->getJson('/api/v1/profile')
            ->assertStatus(200);
    }
}