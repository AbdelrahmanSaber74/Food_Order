<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    public function view(User $user, Order $order): bool
    {
        return $user->role === 'admin'
            || $order->user_id === $user->id
            || $order->driver_id === $user->id;
    }

    public function update(User $user, Order $order): bool
    {
        return $user->role === 'admin';
    }

    public function cancel(User $user, Order $order): bool
    {
        return $order->user_id === $user->id
            && $order->status === 'Pending';
    }
}
