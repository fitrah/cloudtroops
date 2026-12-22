<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $products = Auth::user()->products()
            ->withCount('feedback')
            ->with(['feedback' => fn ($q) => $q->latest()->limit(3)])
            ->latest()
            ->get();

        $articles = Auth::user()->articles()->latest()->get();

        $ownedProductIds = $products->pluck('id');
        $feedbackQuery = \App\Models\Feedback::query()
            ->whereIn('product_id', $ownedProductIds)
            ->with('product')
            ->latest();

        if ($productId = $request->integer('product_id')) {
            $feedbackQuery->where('product_id', $productId);
        }

        if ($willingness = $request->string('willingness')->trim()->toString()) {
            $feedbackQuery->where('willingness', $willingness);
        }

        if ($rating = $request->integer('rating')) {
            $feedbackQuery->where('rating', $rating);
        }

        return view('dashboard', [
            'products' => $products,
            'articles' => $articles,
            'feedbackItems' => $feedbackQuery->paginate(8)->withQueryString(),
            'filters' => $request->only(['product_id', 'willingness', 'rating']),
        ]);
    }
}
