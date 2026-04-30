<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreRestaurantRequest;
use App\Models\Restaurant;
use App\Models\User;
use App\Services\FileUploadService;

class RestaurantController extends Controller
{
    public function __construct(private FileUploadService $uploader) {}

    public function index()
    {
        $restaurants = Restaurant::with('owner')->latest()->paginate(20);
        return view('admin.restaurants.index', compact('restaurants'));
    }

    public function create()
    {
        $owners = User::where('role', 'owner')->get();
        return view('admin.restaurants.create', compact('owners'));
    }

    public function store(StoreRestaurantRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_name'] = $this->uploader->upload($request->file('image'), 'images/restaurants');
        }
        unset($data['image']);

        $data['status'] = 'closed';
        $data['active']  = 'Yes';

        Restaurant::create($data);

        return redirect()->route('admin.restaurants.index')->with('message', 'Restaurant added successfully!');
    }
}
