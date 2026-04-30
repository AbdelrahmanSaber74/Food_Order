<?php

namespace App\Services;

use App\Models\User;
use App\Models\Order;

class WalletService
{
    private const CASHBACK_RATE = 0.05;

    public function creditCashback(User $user, Order $order): void
    {
        $cashback = round($order->total * self::CASHBACK_RATE, 2);
        $user->creditWallet($cashback, "Cashback from order #{$order->id}");
    }

    public function creditRefund(User $user, Order $order, float $amount): void
    {
        $user->creditWallet($amount, "Refund for order #{$order->id}");
    }

    public function debitForOrder(User $user, Order $order, float $amount): void
    {
        $user->debitWallet($amount, "Payment for order #{$order->id}");
    }
}
