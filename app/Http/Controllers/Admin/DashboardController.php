<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use App\Models\Restaurant;
use App\Models\Food;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_revenue' => Order::where('status', 'Delivered')->sum('total'),
            'total_orders' => Order::count(),
            'total_customers' => User::where('role', 'customer')->count(),
            'total_restaurants' => Restaurant::count(),
            'active_foods' => Food::where('active', 'Yes')->count(),
        ];

        $recent_orders = Order::latest()->limit(10)->get();
        
        $sales_chart = Order::where('status', 'Delivered')
            ->select(DB::raw('DATE(order_date) as date'), DB::raw('SUM(total) as revenue'))
            ->groupBy('date')
            ->orderBy('date', 'asc')
            ->limit(7)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'sales_chart'));
    }
}
