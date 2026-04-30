<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreOrderStatusRequest;
use App\Jobs\SendOrderNotification;
use App\Models\Order;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['restaurant', 'customer', 'driver'])->latest()->paginate(20);
        return view('admin.orders.index', compact('orders'));
    }

    public function edit(Order $order)
    {
        return view('admin.orders.edit', compact('order'));
    }

    public function update(StoreOrderStatusRequest $request, Order $order)
    {
        $order->update(['status' => $request->validated('status')]);

        SendOrderNotification::dispatch($order);

        return redirect()->route('admin.orders.index')->with('message', 'Order status updated successfully!');
    }
}
