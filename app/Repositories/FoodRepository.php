<?php

namespace App\Repositories;

use App\Models\Food;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

class FoodRepository extends BaseRepository
{
    public function __construct()
    {
        $this->model = new Food();
    }

    public function getFeaturedFoods(int $limit = 6): Collection
    {
        return Cache::remember("featured_foods_{$limit}", 1800, fn() =>
            Food::active()->featured()->with('category')->limit($limit)->get()
        );
    }

    public function getAllActiveFoods(): Collection
    {
        return Food::active()->with('category')->get();
    }

    public function getFoodsByCategory(int $categoryId): Collection
    {
        return Food::active()->byCategory($categoryId)->with('category')->get();
    }

    public function searchFoods(string $term): Collection
    {
        return Food::active()
            ->where(function ($q) use ($term) {
                $q->where('title', 'LIKE', "%{$term}%")
                  ->orWhere('description', 'LIKE', "%{$term}%");
            })
            ->with('category')
            ->get();
    }

    public function filter(array $params, int $perPage = 12): LengthAwarePaginator
    {
        $query = Food::active()->with(['category', 'restaurant']);

        if (!empty($params['category'])) {
            $query->byCategory((int) $params['category']);
        }

        if (!empty($params['min_price'])) {
            $query->where('price', '>=', $params['min_price']);
        }

        if (!empty($params['max_price'])) {
            $query->where('price', '<=', $params['max_price']);
        }

        if (!empty($params['search'])) {
            $term = $params['search'];
            $query->where(function ($q) use ($term) {
                $q->where('title', 'LIKE', "%{$term}%")
                  ->orWhere('description', 'LIKE', "%{$term}%");
            });
        }

        match($params['sort'] ?? 'latest') {
            'price_low'  => $query->orderBy('price', 'asc'),
            'price_high' => $query->orderBy('price', 'desc'),
            default      => $query->latest(),
        };

        return $query->paginate($perPage);
    }
}
