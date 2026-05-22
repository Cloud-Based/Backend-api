<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index(Request $request)
    {
        $filters = $request->only([
            'search',
            'category',
            'limit',
            'page'
        ]);

        $products = $this->productService->getAll($filters);

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    }

    public function show($id)
    {
        try {

            $product = $this->productService->getById($id);

            return response()->json([
                'success' => true,
                'data' => $product
            ]);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }
    }

    public function store(Request $request)
    {
        try {

            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'price' => 'required|numeric',
                'description' => 'nullable|string',
                'category' => 'required|string|max:255',

                'images' => 'required|array|min:1',
                'images.*' => 'required|string',
            ]);

            $validated['created_by'] = auth()->user()->name;
            $validated['created_by_id'] = auth()->id();

            $product = $this->productService->create($validated);

            return response()->json([
                'success' => true,
                'message' => 'Product created successfully',
                'data' => $product
            ], 201);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 400);
        }
    }

    public function update(Request $request, $id)
    {
        try {

            $validated = $request->validate([
                'title' => 'sometimes|string|max:255',
                'price' => 'sometimes|numeric',
                'description' => 'nullable|string',
                'category' => 'sometimes|string|max:255',

                'images' => 'sometimes|array|min:1',
                'images.*' => 'required|string',
            ]);

            $validated['updated_by'] = auth()->user()->name;
            $validated['updated_by_id'] = auth()->id();

            $product = $this->productService->update($id, $validated);

            return response()->json([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => $product
            ]);

        } catch (ValidationException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 400);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {

            $this->productService->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Product deleted successfully'
            ]);

        } catch (ModelNotFoundException $e) {

            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }
    }
}