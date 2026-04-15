<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

class ProductService
{
    public function getAllProducts(array $filters = [])
    {
        $cacheKey = 'products_' . md5(json_encode($filters));

        return Cache::remember($cacheKey, 600, function () use ($filters) {
            $query = Product::with('category');

            if (isset($filters['category_id'])) {
                $query->where('category_id', $filters['category_id']);
            }

            if (isset($filters['keyword'])) {
                $query->where('name', 'like', '%' . $filters['keyword'] . '%');
            }

            if (isset($filters['min_price'])) {
                $query->where('price', '>=', $filters['min_price']);
            }

            if (isset($filters['max_price'])) {
                $query->where('price', '<=', $filters['max_price']);
            }

            if (isset($filters['in_stock']) && $filters['in_stock'] === true) {
                $query->where('stock_quantity', '>', 0);
            }

            $sort = $filters['sort'] ?? 'latest';
            switch ($sort) {
                case 'price_low_high':
                    $query->orderBy('price', 'asc');
                    break;
                case 'price_high_low':
                    $query->orderBy('price', 'desc');
                    break;
                default:
                    $query->latest();
                    break;
            }

            return $query->paginate($filters['per_page'] ?? 15);
        });
    }

    public function createProduct(array $data)
    {
        $product = Product::create($data);
        $this->clearCache();
        return $product;
    }

    public function updateProduct(Product $product, array $data)
    {
        $product->update($data);
        $this->clearCache();
        return $product;
    }

    public function deleteProduct(Product $product)
    {
        $product->delete();
        $this->clearCache();
    }

    protected function clearCache()
    {
        Cache::flush(); // Simplified for demo; in production, clear specific tags
    }
}
