<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'full_name' => 'Jane Doe',
            'company' => 'Acme Foods',
            'email' => 'jane@acme.example',
            'destination_country' => 'Germany',
            'product_interest' => 'dates',
            'product_slug' => 'mazafati',
            'estimated_volume' => '20 MT / month',
            'message' => 'Please send a quotation.',
            'website' => '',
            'form_started_at' => Crypt::encryptString((string) (now()->timestamp - 10)),
        ], $overrides);
    }

    public function test_valid_contact_message_is_stored_and_redirects_with_success(): void
    {
        $response = $this->post('/contact', $this->payload());

        $response->assertRedirect(route('home').'#wholesale');
        $response->assertSessionHas('contact_sent', true);

        $message = ContactMessage::query()->firstOrFail();
        $this->assertSame('Jane Doe', $message->full_name);
        $this->assertSame('Mazafati Dates', $message->product_name);
        $this->assertSame('Dates', $message->product_interest);
        $this->assertNull($message->read_at);
        $this->assertNotNull($message->reference);
    }

    public function test_contact_form_validates_required_fields_and_rejects_honeypot(): void
    {
        $this->post('/contact', $this->payload(['full_name' => '']))
            ->assertSessionHasErrors('full_name');

        $this->post('/contact', $this->payload(['website' => 'spam']))
            ->assertSessionHasErrors('website');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_too_fast_submission_is_rejected(): void
    {
        $this->post('/contact', $this->payload([
            'form_started_at' => Crypt::encryptString((string) now()->timestamp),
        ]))->assertSessionHasErrors('form_started_at');
    }

    public function test_contact_form_is_rate_limited(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.99']);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $this->payload(['email' => "rate{$i}@acme.example"]))->assertRedirect(route('home').'#wholesale');
        }

        $this->post('/contact', $this->payload(['email' => 'rate6@acme.example']))->assertStatus(429);
    }
}
