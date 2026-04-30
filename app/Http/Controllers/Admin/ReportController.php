<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function sales()
    {
        $salesData = Order::where('status', 'Delivered')
            ->select(
                DB::raw('DATE(order_date) as date'),
                DB::raw('SUM(total) as revenue'),
                DB::raw('COUNT(id) as count')
            )
            ->groupBy('date')
            ->orderBy('date', 'desc')
            ->limit(30)
            ->get();

        return view('admin.reports.sales', compact('salesData'));
    }
}
