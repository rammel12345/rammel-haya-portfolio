<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OwnerTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_one_owner_can_be_provisioned_and_can_sign_in(): void
    {
        $secret = bin2hex(random_bytes(12)).'Aa9!';
        $this->artisan('owner:create')
            ->expectsQuestion('Owner email', 'owner@example.test')
            ->expectsQuestion('Password (12–72 characters, mixed case, number and symbol)', $secret)
            ->expectsQuestion('Confirm password', $secret)
            ->assertSuccessful();
        $owner = User::sole();
        $this->assertTrue($owner->is_owner);
        $this->assertTrue(Hash::check($secret, $owner->password));
        $this->post('/login', ['email' => $owner->email, 'password' => $secret])->assertRedirect();
        $this->assertAuthenticatedAs($owner);
        $this->get('/dashboard')->assertOk();
        $this->artisan('owner:create')->assertFailed();
        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_is_disabled_and_a_member_is_denied(): void
    {
        $this->get('/register')->assertNotFound();
        $this->post('/register')->assertNotFound();
        $user = User::factory()->create();
        $this->assertFalse($user->isFillable('is_owner'));
        $this->actingAs($user)->get('/dashboard')->assertForbidden();
    }
}
