<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Services\FoodOrderService;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    protected $foodOrderService;

    public function __construct(FoodOrderService $foodOrderService)
    {
        $this->foodOrderService = $foodOrderService;
    }

    public function index()
    {
        $data = $this->foodOrderService->getHomepageData();
        return view('frontend.index', $data);
    }
}
