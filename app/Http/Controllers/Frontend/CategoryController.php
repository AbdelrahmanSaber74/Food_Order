<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Repositories\CategoryRepository;
use App\Repositories\FoodRepository;

class CategoryController extends Controller
{
    protected $categoryRepo;
    protected $foodRepo;

    public function __construct(CategoryRepository $categoryRepo, FoodRepository $foodRepo)
    {
        $this->categoryRepo = $categoryRepo;
        $this->foodRepo = $foodRepo;
    }

    public function index()
    {
        $categories = $this->categoryRepo->getAllActiveCategories();
        return view('frontend.categories.index', compact('categories'));
    }

    public function foods($id)
    {
        $category = $this->categoryRepo->findById($id);
        $foods = $this->foodRepo->getFoodsByCategory($id);
        return view('frontend.categories.foods', compact('category', 'foods'));
    }
}
