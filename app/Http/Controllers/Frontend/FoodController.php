<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Repositories\CategoryRepository;
use App\Repositories\FoodRepository;
use Illuminate\Http\Request;

class FoodController extends Controller
{
    public function __construct(
        private FoodRepository     $foodRepo,
        private CategoryRepository $categoryRepo,
    ) {}

    public function index(Request $request)
    {
        $foods      = $this->foodRepo->filter($request->only(['category', 'min_price', 'max_price', 'search', 'sort']));
        $categories = $this->categoryRepo->getAllActiveCategories();

        return view('frontend.foods.index', compact('foods', 'categories'));
    }

    public function search(Request $request)
    {
        return $this->index($request);
    }
}
