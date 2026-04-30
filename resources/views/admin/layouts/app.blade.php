<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Gourmet Express</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/admin.css') }}">
    <style>
        .sidebar { background: #4e73df; min-height: 100vh; padding: 20px; color: white; }
        .sidebar a { display: block; padding: 10px; color: rgba(255,255,255,0.8); font-weight: 600; border-radius: 5px; }
        .sidebar a:hover { background: rgba(255,255,255,0.1); color: white; }
        .sidebar a.active { background: rgba(255,255,255,0.2); color: white; }
    </style>
</head>
<body style="display: flex; background: #f8f9fc;">
    <aside class="sidebar" style="width: 250px;">
        <h2 style="margin-bottom: 30px;">Gourmet Admin</h2>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
        <a href="{{ route('admin.foods.index') }}" class="{{ request()->routeIs('admin.foods.*') ? 'active' : '' }}">Foods</a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Orders</a>
        <hr style="margin: 20px 0; border-color: rgba(255,255,255,0.1);">
        <a href="{{ route('home') }}" target="_blank">View Website</a>
    </aside>

    <main style="flex: 1; padding: 40px; overflow-y: auto;">
        @if(session('message'))
            <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 5px; margin-bottom: 20px;">
                {{ session('message') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
