<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Refund;
use App\Models\WalletTransaction;
use Illuminate\Support\Facades\DB;

class FinanceService
{
    /**
     * Calculate commission for the system based on restaurant settings.
     */
    public function calculateCommission($order)
    {
        $restaurant = $order->restaurant; // Needs to ensure order has restaurant_id
        if (!$restaurant) return 0;

        $rate = $restaurant->commission_rate;
        $type = $restaurant->commission_type;

        if ($type === 'percentage') {
            return ($order->total * $rate) / 100;
        }

        return $rate;
    }

    /**
     * Process a refund to the user's wallet.
     */
    public function processRefund(Order $order, $amount, $reason)
    {
        return DB::transaction(function () use ($order, $amount, $reason) {
            $refund = Refund::create([
                'order_id' => $order->id,
                'amount' => $amount,
                'reason' => $reason,
                'status' => 'approved',
                'refund_method' => 'wallet'
            ]);

            // Add to user wallet
            $user = $order->customer_user; // Assuming relationship
            if ($user) {
                $user->increment('wallet_balance', $amount);

                WalletTransaction::create([
                    'user_id' => $user->id,
                    'amount' => $amount,
                    'type' => 'credit',
                    'description' => "Refund for order #{$order->id}"
                ]);
            }

            $order->update(['status' => 'Cancelled']);

            return $refund;
        });
    }
}
