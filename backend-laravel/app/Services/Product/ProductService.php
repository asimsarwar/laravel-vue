<?php

namespace App\Services\Product;

use App\Models\Product;
use App\Repositories\Product\ProductRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * ProductService
 *
 * Service layer for product business logic operations.
 */
class ProductService implements ProductServiceInterface
{
    /**
     * Product repository instance.
     *
     * @var ProductRepositoryInterface
     */
    protected $productRepository;

    /**
     * Constructor.
     */
    public function __construct(ProductRepositoryInterface $productRepository)
    {
        $this->productRepository = $productRepository;
    }

    /**
     * Get all products.
     */
    public function getAllProducts(): Collection
    {
        $userId = Auth::id();
        return $this->productRepository->getAll($userId);
    }

    /**
     * Get a single product by ID.
     *
     * @throws ModelNotFoundException
     */
    public function getProductById(int $id): Product
    {
        $product = $this->productRepository->findById($id);

        if (! $product) {
            throw new ModelNotFoundException("Product with ID {$id} not found.");
        }

        return $product;
    }

    /**
     * Create a new product.
     */
    public function createProduct(array $data): Product
    {
        return DB::transaction(function () use ($data) {
            $data['user_id'] = Auth::id();

            return $this->productRepository->create($data);
        });
    }

    /**
     * Update an existing product.
     *
     * @throws ModelNotFoundException
     */
    public function updateProduct(int $id, array $data): Product
    {
        return DB::transaction(function () use ($id, $data) {
            $product = $this->productRepository->findById($id);

            if (! $product) {
                throw new ModelNotFoundException("Product with ID {$id} not found.");
            }

            return $this->productRepository->update($id, $data);
        });
    }

    /**
     * Delete a product by ID.
     *
     * @throws ModelNotFoundException
     */
    public function deleteProduct(int $id): bool
    {
        return DB::transaction(function () use ($id) {
            $product = $this->productRepository->findById($id);

            if (! $product) {
                throw new ModelNotFoundException("Product with ID {$id} not found.");
            }

            return $this->productRepository->delete($id);
        });
    }
}

