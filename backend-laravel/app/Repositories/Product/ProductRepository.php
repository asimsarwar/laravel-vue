<?php

namespace App\Repositories\Product;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

/**
 * ProductRepository
 *
 * Eloquent implementation of ProductRepositoryInterface.
 */
class ProductRepository implements ProductRepositoryInterface
{
    /**
     * Product model instance.
     *
     * @var Product
     */
    protected $model;

    /**
     * Constructor.
     */
    public function __construct(Product $model)
    {
        $this->model = $model;
    }

    /**
     * Get all products.
     */
    public function getAll($userId): Collection
    {
        return $this->model->where('user_id', $userId)->get();
    }

    /**
     * Find a product by ID.
     */
    public function findById(int $id): ?Product
    {
        return $this->model->find($id);
    }

    /**
     * Create a new product.
     */
    public function create(array $data): Product
    {
        return $this->model->create($data);
    }

    /**
     * Update an existing product.
     */
    public function update(int $id, array $data): Product
    {
        $product = $this->findById($id);

        $product->update($data);

        return $product->fresh();
    }

    /**
     * Delete a product by ID.
     */
    public function delete(int $id): bool
    {
        $product = $this->findById($id);

        if ($product) {
            return $product->delete();
        }

        return false;
    }
}

