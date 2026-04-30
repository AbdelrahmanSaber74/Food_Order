<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreOrderRequest;
use App\Services\FoodOrderService;
use App\Models\Food;

class OrderController extends Controller
{
    protected $foodOrderService;

    public function __construct(FoodOrderService $foodOrderService)
    {
        $this->foodOrderService = $foodOrderService;
    }

    public function show($id)
    {
        $food = Food::findOrFail($id);
        return view('frontend.order.show', compact('food'));
    }

    public function store(StoreOrderRequest $request)
    {
        $this->foodOrderService->placeOrder($request->validated());
        return redirect()->route('home')->with('message', 'Order placed successfully!');
    }
}
