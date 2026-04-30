<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use App\Services\FileUploadService;

class CategoryController extends Controller
{
    public function __construct(private FileUploadService $uploader) {}

    public function index()
    {
        $categories = Category::latest()->paginate(20);
        return view('admin.categories.index', compact('categories'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(StoreCategoryRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_name'] = $this->uploader->upload($request->file('image'));
        }
        unset($data['image']);

        Category::create($data);

        return redirect()->route('admin.categories.index')->with('message', 'Category added successfully!');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image_name'] = $this->uploader->replace($request->file('image'), $category->image_name);
        }
        unset($data['image']);

        $category->update($data);

        return redirect()->route('admin.categories.index')->with('message', 'Category updated successfully!');
    }

    public function destroy(Category $category)
    {
        $this->uploader->delete($category->image_name);
        $category->delete();
        return redirect()->route('admin.categories.index')->with('message', 'Category deleted successfully!');
    }
}
