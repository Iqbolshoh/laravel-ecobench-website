<?php

namespace Tests\Feature;

use App\Models\Message;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Aziz Karimov',
            'email' => 'aziz@example.com',
            'subject' => 'Smart bench order',
            'message' => 'We would like ten solar benches.',
        ], $overrides);
    }

    public function test_a_valid_message_is_stored_as_unread(): void
    {
        $this->from('/contact')->post('/send_message', $this->payload())
            ->assertRedirect('/contact')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('messages', [
            'sender_email' => 'aziz@example.com',
            'status' => 'unread',
        ]);
    }

    public function test_invalid_input_is_rejected_and_shown_on_the_form(): void
    {
        $before = Message::count();

        $this->from('/contact')->post('/send_message', $this->payload(['email' => 'nope', 'message' => '']))
            ->assertRedirect('/contact')
            ->assertSessionHasErrors(['email', 'message']);

        $this->assertSame($before, Message::count());

        $this->get('/contact')->assertSee('alert alert-danger', false);
    }

    public function test_overlong_messages_are_rejected(): void
    {
        $this->post('/send_message', $this->payload(['message' => str_repeat('a', 5001)]))
            ->assertSessionHasErrors('message');
    }

    public function test_the_form_is_rate_limited(): void
    {
        $before = Message::count();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/send_message', $this->payload())->assertRedirect();
        }

        $this->post('/send_message', $this->payload())->assertStatus(429);
        $this->assertSame($before + 5, Message::count());
    }
}
