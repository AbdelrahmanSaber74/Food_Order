@extends('frontend.layouts.app')

@section('title', 'Your Profile | Gourmet Express')

@section('content')
<section class="container" style="margin-top: 50px;">
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 40px;">
        <!-- Profile Sidebar -->
        <div style="background: white; padding: 30px; border-radius: 20px; box-shadow: var(--shadow); align-self: start;">
            <div style="text-align: center; margin-bottom: 30px;">
                <div style="width: 100px; height: 100px; background: var(--secondary-color); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; margin: 0 auto 15px;">
                    {{ substr($user->name, 0, 1) }}
                </div>
                <h3>{{ $user->name }}</h3>
                <p style="color: var(--text-muted);">{{ $user->email }}</p>
                <span class="badge" style="background: var(--bg-light); color: var(--secondary-color); font-weight: 700; text-transform: uppercase;">{{ $user->role }}</span>
            </div>
            
            <nav style="display: flex; flex-direction: column; gap: 10px;">
                <a href="#" style="padding: 12px; background: var(--bg-light); border-radius: 10px; font-weight: 600; color: var(--primary-color);">Account Settings</a>
                <a href="#" style="padding: 12px; color: var(--text-main);">My Orders</a>
                <a href="#" style="padding: 12px; color: var(--text-main);">Saved Addresses</a>
                <hr style="border-color: var(--bg-light);">
                <a href="{{ route('logout') }}" style="padding: 12px; color: #e74c3c;">Logout</a>
            </nav>
        </div>

        <!-- Main Content -->
        <div style="background: white; padding: 40px; border-radius: 20px; box-shadow: var(--shadow);">
            <h2 style="margin-bottom: 30px;">Profile Settings</h2>
            
            <form action="{{ route('profile.update') }}" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Full Name</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                </div>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Email Address</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                </div>

                <hr style="margin: 30px 0; border-color: var(--bg-light);">
                
                <h3 style="margin-bottom: 20px;">Change Password</h3>
                <p style="color: var(--text-muted); margin-bottom: 20px; font-size: 0.9rem;">Leave blank if you don't want to change it.</p>

                <div style="margin-bottom: 25px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">New Password</label>
                    <input type="password" name="password" style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600;">Confirm New Password</label>
                    <input type="password" name="password_confirmation" style="width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #ddd;">
                </div>

                <button type="submit" class="btn btn-primary" style="padding: 15px 40px;">Save Changes</button>
            </form>
        </div>
    </div>
</section>
@endsection
