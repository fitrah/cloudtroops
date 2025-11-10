<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LeadIntent;
use App\Models\Product;

class LeadIntentController extends Controller
{
    public function index(Request $request)
    {
        $salesId = $request->user()->id;

        $leads = LeadIntent::with('product')
            ->where('sales_id', $salesId)
            ->get();

        return response()->json($leads);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id'            => 'required|exists:products,id',
            'prospect_description'  => 'required|string',
        ]);

        // only allowed if product is published
        $product = Product::where('id', $data['product_id'])
            ->where('status', 'published')
            ->first();

        if (!$product) {
            return response()->json(['message' => 'Product not published'], 422);
        }

        $lead = LeadIntent::create([
            'sales_id'             => $request->user()->id,
            'product_id'           => $data['product_id'],
            'prospect_description' => $data['prospect_description'],
            'status'               => 'new',
        ]);

        return response()->json($lead, 201);
    }
}
