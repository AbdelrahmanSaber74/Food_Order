<?php

namespace App\Http\Controllers\Driver;

use App\Http\Controllers\Controller;
use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::forDriver(Auth::id())
            ->with(['restaurant'])
            ->whereIn('status', [OrderStatus::Ready->value, OrderStatus::OutForDelivery->value])
            ->latest()
            ->get();

        return view('driver.orders.index', compact('orders'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => ['required', Rule::in([OrderStatus::OutForDelivery->value, OrderStatus::Delivered->value])],
        ]);

        if ($order->driver_id !== Auth::id()) {
            abort(403);
        }

        $order->update(['status' => $request->status]);

        return back()->with('message', "Order status updated to {$request->status}");
    }
}
