<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryZone;
use Illuminate\Http\Request;

class DeliveryZoneController extends Controller
{
    public function index()
    {
        $zones = DeliveryZone::all();
        return view('admin.zones.index', compact('zones'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:delivery_zones',
            'delivery_fee' => 'required|numeric',
            'min_order_amount' => 'required|numeric'
        ]);

        DeliveryZone::create($request->all());

        return redirect()->route('admin.zones.index')->with('message', 'Delivery zone added successfully!');
    }
}
