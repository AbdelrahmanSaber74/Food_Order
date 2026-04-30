<?php

namespace App\Repositories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class CategoryRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new Category();
    }

    public function getFeaturedCategories(int $limit = 3): Collection
    {
        return Cache::remember("featured_categories_{$limit}", 3600, fn() =>
            Category::active()->featured()->limit($limit)->get()
        );
    }

    public function getAllActiveCategories(): Collection
    {
        return Cache::remember('active_categories', 3600, fn() =>
            Category::active()->get()
        );
    }
}
