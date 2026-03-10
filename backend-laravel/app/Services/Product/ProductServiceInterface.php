<?php

namespace App\Services\Product;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;

/**
 * ProductServiceInterface
 *
 * Contract for product business logic operations.
 */
interface ProductServiceInterface
{
    /**
     * Get all products.
     *
     * @return Collection
     */
    public function getAllProducts(): Collection;

    /**
     * Get a single product by ID.
     *
     * @param int $id
     * @return Product
     *
     * @throws \Illuminate\Database\Eloquent\ModelNotFoundException
     */
    public function getProductById(int $id): Product;

    /**
     * Create a new product.
     *
     * @param array $data
     * @return Product
     */
    public function createProduct(array $data): Product;

    /**
     * Update an existing product.
     *
     * @param int $id
     * @param array $data
     * @return Product
     *
     * @throws \Illuminate\Database\Eloquent.ModelNotFoundException
     */
    public function updateProduct(int $id, array $data): Product;

    /**
     * Delete a product by ID.
     *
     * @param int $id
     * @return bool
     *
     * @throws \Illuminate\Database\Eloquent.ModelNotFoundException
     */
    public function deleteProduct(int $id): bool;
}

