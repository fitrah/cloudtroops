<?php

namespace App\Http\Controllers;

use App\Models\Product;

class PublicProductController extends Controller
{
    public function index()
    {
        $products = Product::with(['features', 'pricings', 'assets'])
            ->where('status', 'published')
            ->get();

        return response()->json($products);
    }

    public function show($id)
    {
        $product = Product::with(['features', 'pricings', 'assets'])
            ->where('id', $id)
            ->where('status', 'published')
            ->first();

        if (!$product) {
            return response()->json(['message' => 'Not found'], 404);
        }

        return response()->json($product);
    }
}
