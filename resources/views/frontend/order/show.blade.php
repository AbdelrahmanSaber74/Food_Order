@extends('frontend.layouts.app')

@section('title', 'Checkout | Gourmet Express')

@section('content')
    <section class="container">
        <div style="background: var(--bg-white); padding: 40px; border-radius: 20px; box-shadow: var(--shadow); margin: 50px auto; max-width: 800px;">
            <h2 class="text-center">Confirm Your Order</h2>
            
            @if ($errors->any())
                <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('order.store') }}" method="POST">
                @csrf
                <fieldset style="border: none; margin-bottom: 30px;">
                    <legend style="font-size: 1.5rem; font-weight: 700; margin-bottom: 20px; color: var(--secondary-color);">Selected Dish</legend>
                    <div style="display: flex; gap: 20px; align-items: center; background: var(--bg-light); padding: 20px; border-radius: 15px;">
                        @if($food->image_name)
                            <img src="{{ asset('images/'.$food->image_name) }}" alt="{{ $food->title }}" style="width: 100px; height: 100px; object-fit: cover; border-radius: 10px;">
                        @endif
                        <div>
                            <h3>{{ $food->title }}</h3>
                            <p class="food-price">${{ $food->price }}</p>
                            
                            <input type="hidden" name="food" value="{{ $food->title }}">
                            <input type="hidden" name="price" value="{{ $food->price }}">

                            <div style="margin-top: 15px; max-width: 150px;">
                                <label style="display: block; margin-bottom: 8px; font-weight: 600;">Quantity</label>
                                <input type="number" name="qty" value="1" min="1" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ddd;">
                            </div>
                        </div>
                    </div>
                </fieldset>

                <fieldset style="border: none;">
                    <legend style="font-size: 1.5rem; font-weight: 700; margin-bottom: 20px; color: var(--secondary-color);">Delivery Details</legend>
                    
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Full Name</label>
                        <input type="text" name="full_name" placeholder="John Doe" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Phone Number</label>
                        <input type="tel" name="contact" placeholder="+1 234 567 890" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address</label>
                        <input type="email" name="email" placeholder="john@example.com" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 600;">Delivery Address</label>
                        <textarea name="address" rows="5" placeholder="Street, Apartment, City" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;"></textarea>
                    </div>

                    <button type="submit" name="submit" class="btn btn-primary" style="width: 100%;">Place Order Now</button>
                </fieldset>
            </form>
        </div>
    </section>
@endsection
