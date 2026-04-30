<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use App\Models\Order;
use App\Services\FinanceService;
use App\Services\InvoiceService;

class ProcessOrderPayment implements ShouldQueue
{
    use Queueable;

    public function __construct(protected Order $order) {}

    public function handle(FinanceService $financeService, InvoiceService $invoiceService): void
    {
        $financeService->calculateCommission($this->order);
        $invoiceService->createForOrder($this->order);
    }
}
