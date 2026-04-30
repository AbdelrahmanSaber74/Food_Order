<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreFoodRequest;
use App\Http\Requests\Admin\UpdateFoodRequest;
use App\Models\Food;
use App\Models\Category;
use App\Services\FileUploadService;

class FoodController extends Controller
{
    public function __construct(private FileUploadService $uploader) {}

    public function index()
    {
        $foods = Food::with('category')->latest()->paginate(20);
        return view('admin.foods.index', compact('foods'));
    }

    public function create()
    {
        $categories = Category::active()->get();
        return view('admin.foods.create', compact('categories'));
    }

    public function store(StoreFoodRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_name'] = $this->uploader->upload($request->file('image'));
        }
        unset($data['image']);

        Food::create($data);

        return redirect()->route('admin.foods.index')->with('message', 'Food added successfully!');
    }

    public function edit(Food $food)
    {
        $categories = Category::active()->get();
        return view('admin.foods.edit', compact('food', 'categories'));
    }

    public function update(UpdateFoodRequest $request, Food $food)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_name'] = $this->uploader->replace($request->file('image'), $food->image_name);
        }
        unset($data['image']);

        $food->update($data);

        return redirect()->route('admin.foods.index')->with('message', 'Food updated successfully!');
    }

    public function destroy(Food $food)
    {
        $this->uploader->delete($food->image_name);
        $food->delete();
        return redirect()->route('admin.foods.index')->with('message', 'Food deleted successfully!');
    }
}
