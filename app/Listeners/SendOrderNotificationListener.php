<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Events\OrderStatusUpdated;
use App\Jobs\SendOrderNotification;

class SendOrderNotificationListener
{
    public function handle(OrderPlaced|OrderStatusUpdated $event): void
    {
        SendOrderNotification::dispatch($event->order);
    }
}
