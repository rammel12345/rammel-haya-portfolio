<?php

namespace Tests\Feature;

use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class InboxTest extends TestCase
{
    use RefreshDatabase;

    private const DATA = ['name' => 'Demo Visitor', 'email' => 'visitor@example.test', 'message' => 'Hello, portfolio owner.'];

    public function test_public_contact_validates_and_cannot_set_read_state(): void
    {
        $this->post('/contact', ['email' => 'invalid'])->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('messages', 0);
        $this->post('/contact', self::DATA + ['is_read' => true, 'read_at' => '2020-03-03'])->assertRedirect('/');
        $this->assertDatabaseHas('messages', self::DATA + ['is_read' => false, 'read_at' => null]);
        $this->get('/')->assertDontSee(self::DATA['message']);
    }

    public function test_sixth_submission_is_rate_limited(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', self::DATA)->assertRedirect('/');
        }
        $this->post('/contact', self::DATA)->assertStatus(429);
        $this->assertDatabaseCount('messages', 5);
    }

    public function test_private_message_list_detail_read_and_unread_count(): void
    {
        $message = Message::factory()->create();
        $path = '/admin/inbox/'.$message->id;
        foreach (['/admin/inbox', $path] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->patch($path.'/read')->assertRedirect('/login');
        $this->actingAs(User::factory()->create());
        foreach (['/admin/inbox', $path] as $url) {
            $this->get($url)->assertForbidden();
        }
        $this->patch($path.'/read')->assertForbidden();
        $this->assertFalse($message->fresh()->is_read);
        $this->actingAs(User::factory()->create(['is_owner' => true]));
        $this->get('/admin/inbox')->assertInertia(fn (Assert $page) => $page->component('Inbox')->where('unread', 1)->where('current', null)->missing('messages.0.message'));
        $this->get($path)->assertInertia(fn (Assert $page) => $page->where('current.message', $message->message));
        $this->patch($path.'/read')->assertRedirect($path);
        $read = $message->fresh()->read_at;
        $this->assertNotNull($read);
        $this->travel(1)->minute();
        $this->patch($path.'/read');
        $this->assertTrue($read->eq($message->fresh()->read_at));
        $this->get('/dashboard')->assertInertia(fn (Assert $page) => $page->where('unread', 0)->where('messages', 1));
    }
}
