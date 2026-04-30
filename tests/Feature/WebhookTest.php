<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebhookTest extends TestCase
{
    use RefreshDatabase;

    private string $secret = 'test_webhook_secret';

    protected function setUp(): void
    {
        parent::setUp();
        config(['services.stripe.webhook_secret' => $this->secret]);
    }

    public function test_webhook_with_valid_signature_is_accepted()
    {
        $order   = Order::factory()->create(['status' => 'Pending']);
        $payload = json_encode([
            'type' => 'checkout.session.completed',
            'data' => ['object' => ['metadata' => ['order_id' => $order->id]]],
        ]);
        $timestamp = time();
        $sig = hash_hmac('sha256', "{$timestamp}.{$payload}", $this->secret);

        $response = $this->postJson('/api/webhooks/stripe', json_decode($payload, true), [
            'Stripe-Signature' => "t={$timestamp},v1={$sig}",
            'Content-Type'     => 'application/json',
        ]);

        $response->assertJson(['status' => 'success']);
        $this->assertDatabaseHas('orders', ['id' => $order->id, 'status' => 'Accepted']);
    }

    public function test_webhook_with_invalid_signature_is_rejected()
    {
        $response = $this->postJson('/api/webhooks/stripe', ['type' => 'checkout.session.completed'], [
            'Stripe-Signature' => 't=123,v1=invalidsig',
        ]);

        $response->assertStatus(403);
    }

    public function test_webhook_without_signature_is_rejected()
    {
        $response = $this->postJson('/api/webhooks/stripe', ['type' => 'test']);
        $response->assertStatus(403);
    }
}
