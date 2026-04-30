<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $restaurant = Auth::user()->restaurant;
        
        if (!$restaurant) {
            return redirect('/')->with('message', 'No restaurant linked to your account. Please contact admin.');
        }

        $stats = [
            'total_foods' => $restaurant->foods()->count(),
            'open_status' => $restaurant->status,
        ];

        return view('owner.dashboard', compact('restaurant', 'stats'));
    }
}
