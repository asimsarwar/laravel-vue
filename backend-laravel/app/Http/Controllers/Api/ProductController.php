<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Product\ProductRequest;
use App\Services\Product\ProductServiceInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Throwable;

/**
 * ProductController
 *
 * Handles API CRUD operations for products.
 */
class ProductController extends Controller
{
    /**
     * Product service instance.
     *
     * @var ProductServiceInterface
     */
    protected $productService;

    /**
     * Constructor.
     */
    public function __construct(ProductServiceInterface $productService)
    {
        $this->productService = $productService;
    }

    /**
     * List all products.
     */
    public function index(): JsonResponse
    {
        try {
            return response()->json([
                'products' => $this->productService->getAllProducts(),
            ]);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to fetch products',
            ], 500);
        }
    }

    /**
     * Show a single product by ID.
     */
    public function show(int $id): JsonResponse
    {
        try {
            $product = $this->productService->getProductById($id);

            return response()->json(['product' => $product]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Product not found'], 404);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to fetch product',
            ], 500);
        }
    }

    /**
     * Create a new product.
     */
    public function store(ProductRequest $request): JsonResponse
    {
        try {
            $product = $this->productService->createProduct($request->validated());

            return response()->json([
                'message' => 'Product created successfully',
                'product' => $product,
            ], 201);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to create product',
            ], 500);
        }
    }

    /**
     * Update an existing product by ID.
     */
    public function update(ProductRequest $request, int $id): JsonResponse
    {
        try {
            $product = $this->productService->updateProduct($id, $request->validated());

            return response()->json([
                'message' => 'Product updated successfully',
                'product' => $product,
            ]);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Product not found'], 404);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to update product',
            ], 500);
        }
    }

    /**
     * Delete a product by ID.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $this->productService->deleteProduct($id);

            return response()->json(['message' => 'Product deleted successfully']);
        } catch (ModelNotFoundException $e) {
            return response()->json(['message' => 'Product not found'], 404);
        } catch (Throwable $e) {
            return response()->json([
                'message' => 'Failed to delete product',
            ], 500);
        }
    }
}

