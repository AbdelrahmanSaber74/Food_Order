<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use App\Models\Order;
use Illuminate\Support\Facades\Log;

class StripeWebhookController extends Controller
{
    public function handle(Request $request, InvoiceService $invoiceService)
    {
        $payload   = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        if (!$this->verifySignature($payload, $sigHeader, $secret)) {
            Log::warning('Stripe webhook: invalid signature', ['ip' => $request->ip()]);
            return response()->json(['error' => 'Invalid signature'], 403);
        }

        $event = json_decode($payload, true);
        $type  = $event['type'] ?? null;

        if ($type === 'checkout.session.completed') {
            $session = $event['data']['object'];
            $orderId = $session['metadata']['order_id'] ?? null;

            $order = Order::find($orderId);
            if (!$order) {
                return response()->json(['status' => 'order_not_found']);
            }

            $order->update(['status' => 'Accepted']);
            $invoiceService->createForOrder($order);
        }

        return response()->json(['status' => 'success']);
    }

    private function verifySignature(string $payload, ?string $sigHeader, ?string $secret): bool
    {
        if (!$sigHeader || !$secret) {
            return false;
        }

        // Parse t= and v1= from Stripe-Signature header
        $parts = [];
        foreach (explode(',', $sigHeader) as $part) {
            [$k, $v] = array_pad(explode('=', $part, 2), 2, '');
            $parts[$k] = $v;
        }

        if (empty($parts['t']) || empty($parts['v1'])) {
            return false;
        }

        // Reject timestamps older than 5 minutes to prevent replay attacks
        if (abs(time() - (int) $parts['t']) > 300) {
            return false;
        }

        $expected = hash_hmac('sha256', $parts['t'] . '.' . $payload, $secret);

        return hash_equals($expected, $parts['v1']);
    }
}
