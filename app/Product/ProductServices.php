<?php

namespace App\Services;

use App\Repositories\ProductRepository;

class ProductService
{
    protected $repo;

    public function __construct(ProductRepository $repo)
    {
        $this->repo = $repo;
    }

    public function getAll($filters)
    {
        return $this->repo->getAll($filters);
    }

    public function getOne($id)
    {
        return $this->repo->find($id);
    }

    public function create($data)
    {
        if ($data['price'] <= 0 || $data['stock'] < 0) {
            throw new \Exception("Invalid price or stock");
        }

        return $this->repo->create($data);
    }

    public function update($id, $data)
    {
        if ($data['price'] < 0 || $data['stock'] < 0) {
            throw new \Exception("Negative values not allowed");
        }

        return $this->repo->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repo->delete($id);
    }
}