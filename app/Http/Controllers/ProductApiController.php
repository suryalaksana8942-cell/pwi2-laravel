<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar data produk',
            'data' => Product::all(),
        ], 200);
    }

    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Produk tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data produk',
            'data' => $product,
        ], 200);
    }
}