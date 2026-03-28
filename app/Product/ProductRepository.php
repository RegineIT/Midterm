<?php

namespace App\Repositories;

use App\Models\Product;

class ProductRepository
{
    public function getAll($filters = [])
    {
        $query = Product::query();

        if (isset($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (isset($filters['min_price']) && isset($filters['max_price'])) {
            $query->whereBetween('price', [$filters['min_price'], $filters['max_price']]);
        }

        if (isset($filters['stock'])) {
            $query->where('stock', '>=', $filters['stock']);
        }

        return $query->get();
    }

    public function find($id)
    {
        return Product::findOrFail($id);
    }

    public function create($data)
    {
        return Product::create($data);
    }

    public function update($id, $data)
    {
        $product = $this->find($id);
        $product->update($data);
        return $product;
    }

    public function delete($id)
    {
        return Product::destroy($id);
    }
}