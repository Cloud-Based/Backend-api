<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    public function getAll(array $filters = [])
    {
        $cacheKey = 'products:' . md5(json_encode($filters));

        return Cache::remember($cacheKey, 60, function () use ($filters) {

            $query = Product::query();

            if (!empty($filters['search'])) {
                $query->where('title', 'like', '%' . $filters['search'] . '%');
            }

            if (!empty($filters['category'])) {
                $query->where('category', $filters['category']);
            }

            $limit = $filters['limit'] ?? 10;

            return $query->latest()->paginate($limit);
        });
    }

    public function getById($id)
    {
        $cacheKey = "product:" . $id;

        $product = Cache::remember($cacheKey, 60, function () use ($id) {
            return Product::find($id);
        });

        return $product;
    }

    public function create(array $data)
    {
        return Product::create($data);
    }

    public function update($id, array $data)
    {
        $product = Product::findOrFail($id);

        $product->update($data);

        Cache::forget("product:{$id}");
        $this->clearListCache();

        return $product->fresh();
    }

    public function delete($id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        Cache::forget("product:{$id}");
        $this->clearListCache();

        return true;
    }

    private function clearListCache()
    {
        Cache::flush();
    }
}