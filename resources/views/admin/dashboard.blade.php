@extends('admin.layouts.app')

@section('content')
<div class="dashboard-container" style="padding: 30px; background: #f8fafc; min-height: 100vh;">
    <!-- Stats Header -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 20px; margin-bottom: 40px;">
        <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #3498db;">
            <p style="color: #64748b; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">TOTAL REVENUE</p>
            <h2 style="color: #1e293b; font-size: 1.8rem;">${{ number_format($stats['total_revenue'], 2) }}</h2>
        </div>
        <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #2ecc71;">
            <p style="color: #64748b; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">TOTAL ORDERS</p>
            <h2 style="color: #1e293b; font-size: 1.8rem;">{{ $stats['total_orders'] }}</h2>
        </div>
        <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #f1c40f;">
            <p style="color: #64748b; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">CUSTOMERS</p>
            <h2 style="color: #1e293b; font-size: 1.8rem;">{{ $stats['total_customers'] }}</h2>
        </div>
        <div class="stat-card" style="background: white; padding: 25px; border-radius: 15px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border-left: 5px solid #9b59b6;">
            <p style="color: #64748b; font-size: 0.9rem; font-weight: 600; margin-bottom: 10px;">RESTAURANTS</p>
            <h2 style="color: #1e293b; font-size: 1.8rem;">{{ $stats['total_restaurants'] }}</h2>
        </div>
    </div>

    <!-- Main Grid -->
    <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 30px;">
        <!-- Recent Orders Table -->
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px;">
                <h3 style="color: #1e293b;">Recent Orders</h3>
                <a href="{{ route('admin.orders.index') }}" style="color: #3498db; text-decoration: none; font-weight: 600;">View All</a>
            </div>
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="text-align: left; border-bottom: 2px solid #f1f5f9;">
                        <th style="padding: 15px 10px; color: #64748b;">Order ID</th>
                        <th style="padding: 15px 10px; color: #64748b;">Customer</th>
                        <th style="padding: 15px 10px; color: #64748b;">Amount</th>
                        <th style="padding: 15px 10px; color: #64748b;">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recent_orders as $order)
                    <tr style="border-bottom: 1px solid #f1f5f9;">
                        <td style="padding: 15px 10px; font-weight: 600;">#{{ $order->id }}</td>
                        <td style="padding: 15px 10px;">{{ $order->customer_name }}</td>
                        <td style="padding: 15px 10px;">${{ number_format($order->total, 2) }}</td>
                        <td style="padding: 15px 10px;">
                            <span style="padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 700; background: #e0f2fe; color: #0369a1;">
                                {{ $order->status }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <!-- Quick Actions Sidebar -->
        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div style="background: #1e293b; color: white; padding: 30px; border-radius: 20px;">
                <h3 style="margin-bottom: 20px;">Quick Actions</h3>
                <div style="display: flex; flex-direction: column; gap: 10px;">
                    <a href="{{ route('admin.foods.create') }}" style="background: rgba(255,255,255,0.1); padding: 12px; border-radius: 10px; color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                        <span>➕ Add New Food</span>
                    </a>
                    <a href="{{ route('admin.restaurants.create') }}" style="background: rgba(255,255,255,0.1); padding: 12px; border-radius: 10px; color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                        <span>🏢 Register Restaurant</span>
                    </a>
                    <a href="{{ route('admin.coupons.create') }}" style="background: rgba(255,255,255,0.1); padding: 12px; border-radius: 10px; color: white; text-decoration: none; display: flex; align-items: center; gap: 10px;">
                        <span>🎫 Create Coupon</span>
                    </a>
                </div>
            </div>

            <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);">
                <h3 style="color: #1e293b; margin-bottom: 15px;">System Health</h3>
                <div style="display: flex; align-items: center; gap: 10px; color: #2ecc71;">
                    <div style="width: 10px; height: 10px; background: #2ecc71; border-radius: 50%;"></div>
                    <span>All services operational</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
