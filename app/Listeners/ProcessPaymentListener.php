<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Jobs\ProcessOrderPayment;

class ProcessPaymentListener
{
    public function handle(OrderPlaced $event): void
    {
        ProcessOrderPayment::dispatch($event->order);
    }
}
