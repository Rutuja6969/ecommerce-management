<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with([
            'category',
            'variants' => function ($query) {
                $query->where('status', 1);
            }
        ])
        ->where('status', 1)
        ->latest()
        ->paginate(10);

        return response()->json([
            'status' => true,
            'message' => 'Products fetched successfully.',
            'data' => $products
        ]);
    }

    public function show($id)
    {
        $product = Product::with([
            'category',
            'variants' => function ($query) {
                $query->where('status', 1);
            }
        ])
        ->where('status', 1)
        ->find($id);

        if (!$product) {
            return response()->json([
                'status' => false,
                'message' => 'Product not found.'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'message' => 'Product fetched successfully.',
            'data' => $product
        ]);
    }
}