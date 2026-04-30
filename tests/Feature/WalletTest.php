<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\WalletService;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WalletTest extends TestCase
{
    use RefreshDatabase;

    public function test_cashback_is_credited_after_order()
    {
        $user  = User::factory()->create(['wallet_balance' => 0]);
        $order = Order::factory()->create(['total' => 100, 'user_id' => $user->id]);

        app(WalletService::class)->creditCashback($user, $order);

        $this->assertEquals(5.00, $user->fresh()->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'type'    => 'credit',
            'amount'  => 5.00,
        ]);
    }

    public function test_refund_credits_wallet()
    {
        $user  = User::factory()->create(['wallet_balance' => 0]);
        $order = Order::factory()->create(['user_id' => $user->id]);

        app(WalletService::class)->creditRefund($user, $order, 50);

        $this->assertEquals(50.00, $user->fresh()->wallet_balance);
        $this->assertDatabaseHas('wallet_transactions', [
            'user_id' => $user->id,
            'type'    => 'credit',
            'amount'  => 50.00,
        ]);
    }
}
