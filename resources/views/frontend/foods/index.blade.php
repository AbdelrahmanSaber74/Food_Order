@extends('frontend.layouts.app')

@section('title', 'All Foods | Gourmet Express')

@section('content')
    <section class="food-search text-center">
        <div class="container">
            <form action="{{ route('food.search') }}" method="POST">
                @csrf
                <input type="search" name="search" placeholder="Search for Food.." required>
                <button type="submit" name="submit" class="btn btn-primary">Search</button>
            </form>
        </div>
    </section>

    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Our Full Menu</h2>
            <div class="food-menu-grid">
                @forelse($foods as $food)
                    <div class="food-card">
                        <div class="food-img-container">
                            @if($food->image_name)
                                <img src="{{ asset('images/'.$food->image_name) }}" alt="{{ $food->title }}" class="food-img">
                            @else
                                <div class="error">Image not Available</div>
                            @endif
                        </div>
                        <div class="food-desc">
                            <h4>{{ $food->title }}</h4>
                            <p class="food-price">${{ $food->price }}</p>
                            <p class="food-detail">{{ $food->description }}</p>
                            <div style="display: flex; gap: 10px;">
                                <a href="{{ route('order.show', $food->id) }}" class="btn btn-primary">Order Now</a>
                                <a href="{{ route('cart.add', $food->id) }}" class="btn" style="background: var(--bg-light); color: var(--text-main); border: 1px solid #ddd;">Add to Cart</a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-center">No food items found.</p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
