<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ProductService;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        $products = $this->productService->getAllProducts();
        return view('products.index', compact('products'));
    }

    public function getProducts()
    {
        $products = $this->productService->getAllProducts();
        $totalSum = $this->productService->getTotalSum();
        
        return response()->json([
            'success' => true,
            'products' => $products,
            'totalSum' => $totalSum
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0'
        ]);

        $product = $this->productService->addProduct(
            $validated['product_name'],
            $validated['quantity'],
            $validated['price']
        );

        $products = $this->productService->getAllProducts();
        $totalSum = $this->productService->getTotalSum();

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully',
            'product' => $product,
            'products' => $products,
            'totalSum' => $totalSum
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|numeric|min:0',
            'price' => 'required|numeric|min:0'
        ]);

        $product = $this->productService->updateProduct(
            $id,
            $validated['product_name'],
            $validated['quantity'],
            $validated['price']
        );

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $products = $this->productService->getAllProducts();
        $totalSum = $this->productService->getTotalSum();

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully',
            'product' => $product,
            'products' => $products,
            'totalSum' => $totalSum
        ]);
    }

    public function destroy($id)
    {
        $result = $this->productService->deleteProduct($id);

        if (!$result) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $products = $this->productService->getAllProducts();
        $totalSum = $this->productService->getTotalSum();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully',
            'products' => $products,
            'totalSum' => $totalSum
        ]);
    }
}
