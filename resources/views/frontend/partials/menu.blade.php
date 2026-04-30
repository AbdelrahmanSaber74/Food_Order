<section class="navbar">
    <div class="container">
        <div class="logo">
            <a href="{{ route('home') }}" title="Logo">
                <img src="{{ asset('images/logo.png') }}" alt="Restaurant Logo" class="img-responsive">
            </a>
        </div>

        <nav class="menu">
            <ul>
                <li><a href="{{ route('home') }}">Home</a></li>
                <li><a href="{{ route('category.index') }}">Categories</a></li>
                <li><a href="{{ route('food.index') }}">Foods</a></li>
                <li style="position: relative;">
                    <a href="{{ route('cart.index') }}">Cart
                        @if(session('cart') && count(session('cart')) > 0)
                            <span style="background:var(--primary-color); color:white; font-size:0.7rem; padding:2px 6px; border-radius:50%; position:absolute; top:-10px; right:-15px;">
                                {{ count(session('cart')) }}
                            </span>
                        @endif
                    </a>
                </li>
                @auth
                    <li><a href="{{ route('logout') }}">Logout</a></li>
                @else
                    <li><a href="{{ route('login') }}">Login</a></li>
                @endauth
            </ul>
        </nav>

        <div class="clearfix"></div>
    </div>
</section>
