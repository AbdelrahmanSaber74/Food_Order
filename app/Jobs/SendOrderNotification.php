<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Order;
use App\Notifications\OrderStatusChanged;

class SendOrderNotification implements ShouldQueue
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function handle(): void
    {
        // For database notifications
        // If the order has a customer email, we could notify that user object
        // Assuming we find the user by email
        $user = \App\Models\User::where('email', $this->order->customer_email)->first();
        
        if ($user) {
            $user->notify(new OrderStatusChanged($this->order));
        }
    }
}
