@extends('frontend.layouts.app')

@section('content')
    <!-- HERO / SEARCH SECTION -->
    <section class="food-search text-center">
        <div class="container">
            <h1 style="font-size: 3.5rem; margin-bottom: 20px;">Craving Something Delicious?</h1>
            <p style="font-size: 1.2rem; margin-bottom: 40px; opacity: 0.9;">Discover the best foods from top-rated local restaurants.</p>
            <form action="{{ route('food.search') }}" method="POST">
                @csrf
                <input type="search" name="search" placeholder="Search for sushi, pizza, burgers..." required>
                <button type="submit" name="submit" class="btn btn-primary">Search Now</button>
            </form>
        </div>
    </section>

    <!-- CATEGORIES SECTION -->
    <section class="categories">
        <div class="container">
            <h2 class="text-center">Explore by Category</h2>
            <div class="categories-grid">
                @foreach($categories as $category)
                    <a href="{{ route('category.foods', $category->id) }}">
                        <div class="category-card">
                            @if($category->image_name)
                                <img src="{{ asset('images/'.$category->image_name) }}" alt="{{ $category->title }}">
                            @else
                                <div class="error">Image not Available</div>
                            @endif
                            <div class="category-text">
                                <h3>{{ $category->title }}</h3>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <!-- FOOD MENU SECTION -->
    <section class="food-menu">
        <div class="container">
            <h2 class="text-center">Our Signature Dishes</h2>
            <div class="food-menu-grid">
                @foreach($foods as $food)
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
                            <a href="{{ route('order.show', $food->id) }}" class="btn btn-primary">Order Now</a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="text-center" style="margin-top: 50px;">
                <a href="{{ route('food.index') }}" style="color: var(--primary-color); font-weight: 700;">See All Delicacies &rarr;</a>
            </div>
        </div>
    </section>
@endsection
