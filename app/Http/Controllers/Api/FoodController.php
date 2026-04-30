<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CategoryResource;
use App\Http\Resources\FoodResource;
use App\Models\Category;
use App\Models\Food;

class FoodController extends Controller
{
    public function index()
    {
        $foods = Food::active()->with('category')->paginate(20);
        return FoodResource::collection($foods);
    }

    public function categories()
    {
        $categories = Category::active()->get();
        return CategoryResource::collection($categories);
    }

    public function show(int $id)
    {
        $food = Food::active()->with('category')->find($id);
        if (!$food) {
            return response()->json(['message' => 'Food not found'], 404);
        }
        return new FoodResource($food);
    }
}
