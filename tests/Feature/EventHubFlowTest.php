<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventHubFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_and_be_redirected_to_user_dashboard(): void
    {
        $response = $this->post('/register', [
            'name' => 'Budi User',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('user.dashboard'));
        $this->assertDatabaseHas('users', [
            'email' => 'budi@example.com',
            'role' => 'user',
        ]);
    }

    public function test_admin_can_view_event_management_page(): void
    {
        User::create([
            'name' => 'Admin EventHub',
            'email' => 'admin@example.com',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->actingAs(User::where('email', 'admin@example.com')->first())
            ->get('/admin/events')
            ->assertOk();
    }
}
