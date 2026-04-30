<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class TrackingController extends Controller
{
    /**
     * Update driver's live location.
     */
    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric'
        ]);

        $user = Auth::user();
        if ($user->role !== 'driver') {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $user->update([
            'latitude' => $request->latitude,
            'longitude' => $request->longitude
        ]);

        return response()->json(['message' => 'Location updated']);
    }

    /**
     * Get order tracking info for the customer.
     */
    public function trackOrder($orderId)
    {
        $order = Order::with('driver')->findOrFail($orderId);

        if (!$order->driver) {
            return response()->json(['status' => 'Preparing', 'location' => null]);
        }

        return response()->json([
            'status' => $order->status,
            'driver_name' => $order->driver->name,
            'latitude' => $order->driver->latitude,
            'longitude' => $order->driver->longitude
        ]);
    }
}
