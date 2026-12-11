<?php

namespace App\Http\Controllers;

use App\Models\CategoryProduct;

class CategoryApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'success' => true,
            'message' => 'Daftar data kategori produk',
            'data' => CategoryProduct::all(),
        ], 200);
    }

    public function show($id)
    {
        $category = CategoryProduct::find($id);

        if (!$category) {
            return response()->json([
                'success' => false,
                'message' => 'Kategori tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data kategori produk',
            'data' => $category,
        ], 200);
    }
}