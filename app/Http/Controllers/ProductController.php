<?php

namespace App\Http\Controllers;

use App\Services\ProductService;
use Exception;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected $productService;

    public function __construct(ProductService $productService)
    {
        $this->productService = $productService;
    }

    public function index()
    {
        return view('products');
    }

    public function getProductsData()
    {
        $products = $this->productService->getAllProducts();

        return response()->json(['data' => $products]);
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'sku' => 'nullable|string|max:100|unique:products',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        try {
            $product = $this->productService->createProduct($validatedData);

            return response()->json([
                'message' => 'Produk berhasil ditambahkan!',
                'data' => $product,
            ], 201);

        } catch (Exception $e) {
            return response()->json([
                'message' => 'Terjadi kesalahan pada server.',
            ], 500);
        }
    }

    public function show($id)
    {
        $product = $this->productService->getProductById($id);

        if (! $product) {
            return response()->json(['message' => 'Produk tidak ditemukan'], 404);
        }

        return response()->json(['data' => $product]);
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'sku' => 'nullable|string|max:100|unique:products,sku,'.$id,
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'is_active' => 'required|boolean',
        ]);

        try {
            $product = $this->productService->updateProduct($id, $validatedData);

            return response()->json([
                'message' => 'Produk berhasil diperbarui!',
                'data' => $product,
            ]);
        } catch (Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan server.'], 500);
        }
    }

    public function destroy(int $id)
    {
        try {
            $product = $this->productService->getProductById($id);
            if (! $product) {
                return response()->json(['message' => 'Produk tidak ditemukan'], 400);
            }

            $this->productService->deleteProduct($id);

            return response()->json([
                'message' => 'Produk berhasil dihapus!',
            ], 200);

        } catch (Exception $e) {
            return response()->json(['message' => 'Terjadi kesalahan server.'], 500);
        }
    }
}
