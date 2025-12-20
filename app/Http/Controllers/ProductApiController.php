<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use App\Http\Requests\StoreProductRequest;

/**
 * @OA\Info(
 * title="Product Management API",
 * version="1.0.0",
 * description="This is a professional Product CRUD API documentation."
 * )
 * * @OA\Server(
 * url="http://localhost:8000",
 * description="Primary API Server"
 * )
 */

class ProductApiController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    /**
     * @OA\Get(
     * path="/api/products",
     * summary="Get all products list",
     * tags={"Products"},
     * @OA\Response(response=200, description="Successful operation"),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */

    public function index()
    {
        $products = $this->productService->getAllProducts();

        return response()->json([
            'success'   => true,
            'data'      => $products
        ], $status = 200);
    }

    /**
     * @OA\Post(
     * path="/api/products",
     * summary="Create a new product",
     * tags={"Products"},
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * required={"name", "price"},
     * @OA\Property(property="name", type="string", example="MacBook Pro M3"),
     * @OA\Property(property="description", type="string", example="High performance laptop"),
     * @OA\Property(property="price", type="number", format="float", example=1999.99)
     * )
     * ),
     * @OA\Response(response=201, description="Product created successfully"),
     * @OA\Response(response=422, description="Validation Error"),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */
    public function store(StoreProductRequest $request)
    {
        $product = $this->productService->createProduct($request->validated());

        return response()->json([
            'success'   => true,
            'message'   => 'Product Create Sucessfully',
            'data'      => $product
        ], status:201);
    }

    /**
     * @OA\Get(
     * path="/api/products/{id}",
     * summary="Get a single product details",
     * tags={"Products"},
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     * @OA\Response(response=200, description="Product found"),
     * @OA\Response(response=404, description="Product not found"),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */
    public function show(int $id)
    {
        $product = $this->productService->getProductById($id);

        return response()->json([
            'success'   => true,
            'data'   => $product
        ], status:200);
    }

    /**
     * @OA\Put(
     * path="/api/products/{id}",
     * summary="Update an existing product",
     * tags={"Products"},
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     * @OA\RequestBody(
     * required=true,
     * @OA\JsonContent(
     * @OA\Property(property="name", type="string"),
     * @OA\Property(property="description", type="string"),
     * @OA\Property(property="price", type="number")
     * )
     * ),
     * @OA\Response(response=200, description="Product updated successfully"),
     * @OA\Response(response=404, description="Product not found"),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */
    public function update(StoreProductRequest $request, int $id)
    {
        $product = $this->productService->updateProduct($id, $request->validated());
        
        return response()->json([
            'success'   => true,
            'message'   => 'Product Updated Sucessfully',
            'data'      => $product
        ], status:200);
    }

    /**
     * @OA\Delete(
     * path="/api/products/{id}",
     * summary="Delete a product",
     * tags={"Products"},
     * @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     * @OA\Response(response=200, description="Product deleted successfully"),
     * @OA\Response(response=404, description="Product not found"),
     * @OA\Response(response=500, description="Internal Server Error")
     * )
     */
    public function destroy(int $id)
    {
        $product = $this->productService->deleteProduct($id);

        return response()->json([
            'success'   => true,
            'message'   => 'Product Deleted'
        ], status: 200);
    }
}
