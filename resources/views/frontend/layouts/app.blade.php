<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Gourmet Express')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles')
</head>
<body>
    @include('frontend.partials.menu')

    @if(session('message'))
        <div class="container" style="margin-top: 20px;">
            <div class="alert alert-success">{{ session('message') }}</div>
        </div>
    @endif

    @yield('content')

    @include('frontend.partials.footer')

    @yield('scripts')
</body>
</html>
