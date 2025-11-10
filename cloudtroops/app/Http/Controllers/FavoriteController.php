<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SalesFavorite;
use App\Models\Product;

class FavoriteController extends Controller
{
    public function index(Request $request)
    {
        $salesId = $request->user()->id;

        $favorites = SalesFavorite::with(['product.features','product.pricings','product.commissions','product.assets'])
            ->where('sales_id', $salesId)
            ->get();

        return response()->json($favorites);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        // cek product must be published for sales
        $product = Product::where('id', $data['product_id'])
            ->where('status', 'published')
            ->first();

        if (!$product) {
            return response()->json(['message' => 'Product not available'], 422);
        }

        $fav = SalesFavorite::firstOrCreate([
            'sales_id'   => $request->user()->id,
            'product_id' => $data['product_id'],
        ]);

        return response()->json($fav, 201);
    }
}
