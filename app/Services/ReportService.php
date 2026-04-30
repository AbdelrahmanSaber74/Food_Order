<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Food;
use App\Models\Order;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getDashboardStats(): array
    {
        return Cache::remember('dashboard_stats', 300, function () {
            return [
                'categories' => Category::count(),
                'foods'      => Food::count(),
                'orders'     => Order::count(),
                'revenue'    => Order::delivered()->sum('total'),
            ];
        });
    }

    public function getSalesData(int $days = 30): array
    {
        return Order::delivered()
            ->select(
                DB::raw('DATE(order_date) as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(id) as count')
            )
            ->where('order_date', '>=', now()->subDays($days))
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->get()
            ->toArray();
    }
}
