<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Invoice;
use Illuminate\Support\Str;

class InvoiceService
{
    public function createForOrder(Order $order)
    {
        return Invoice::create([
            'order_id' => $order->id,
            'invoice_number' => 'INV-' . strtoupper(Str::random(8)),
            'subtotal' => $order->price * $order->qty,
            'tax' => get_setting('tax_percentage', 0),
            'delivery_fee' => $order->delivery_fee,
            'discount' => $order->coupon_discount,
            'total' => $order->total,
        ]);
    }
}
