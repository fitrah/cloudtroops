<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        $type = (string) $request->query('type', 'all');
        $type = in_array($type, ['all', 'artikel', 'produk'], true) ? $type : 'all';
        $sort = $request->query('sort') === 'top' ? 'top' : 'latest';
        $category = (string) $request->query('category', '');
        if (! array_key_exists($category, Article::CATEGORIES)) {
            $category = '';
        }
        $q = trim((string) $request->query('q', ''));

        $articlesQuery = Article::query()->published()->with(['user', 'tags'])
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($q, fn ($query) => $query->where(fn ($inner) => $inner
                ->where('title', 'ilike', "%{$q}%")
                ->orWhere('excerpt', 'ilike', "%{$q}%")
                ->orWhere('body', 'ilike', "%{$q}%")));

        if ($sort === 'top') {
            $articlesQuery->popular();
        } else {
            $articlesQuery->latest('published_at');
        }

        $productsQuery = Product::query()->where('publication_status', 'published')
            ->withCount('feedback')
            ->when($request->query('stage'), fn ($query, $stage) => $query->where('stage', $stage))
            ->when($request->query('goal'), fn ($query, $goal) => $query->where('goal', $goal))
            ->when($q, fn ($query) => $query->where(fn ($inner) => $inner
                ->where('name', 'ilike', "%{$q}%")
                ->orWhere('tagline', 'ilike', "%{$q}%")
                ->orWhere('description', 'ilike', "%{$q}%")
                ->orWhere('category', 'ilike', "%{$q}%")));

        if ($sort === 'top') {
            $productsQuery->orderByDesc('upvotes_count')->orderByDesc('created_at');
        } else {
            $productsQuery->latest();
        }

        $articles = null;
        $products = null;
        $items = collect();

        if ($type === 'artikel') {
            $articles = $articlesQuery->paginate(9)->withQueryString();
        } elseif ($type === 'produk') {
            $products = $productsQuery->paginate(9)->withQueryString();
        } else {
            $articleItems = $articlesQuery->limit(6)->get();
            $productItems = $productsQuery->limit(6)->get();

            $items = $articleItems
                ->map(fn ($article) => ['type' => 'article', 'model' => $article])
                ->concat($productItems->map(fn ($product) => ['type' => 'product', 'model' => $product]))
                ->sortByDesc(function ($item) use ($sort) {
                    if ($sort === 'top') {
                        return $item['type'] === 'article'
                            ? $item['model']->score()
                            : $item['model']->upvotes_count + ($item['model']->feedback_count * 2);
                    }

                    return $item['type'] === 'article'
                        ? optional($item['model']->published_at)->getTimestamp()
                        : optional($item['model']->created_at)->getTimestamp();
                })
                ->take(12)
                ->values();
        }

        return view('home', [
            'type' => $type,
            'sort' => $sort,
            'category' => $category,
            'q' => $q,
            'articles' => $articles,
            'products' => $products,
            'items' => $items,
            'categories' => Article::CATEGORIES,
            'stats' => [
                'articles' => Article::query()->published()->count(),
                'products' => Product::query()->where('publication_status', 'published')->count(),
                'members' => User::count(),
            ],
            'stageOptions' => ['idea' => 'Idea', 'prototype' => 'Prototype', 'beta' => 'Beta', 'live' => 'Live'],
            'goalOptions' => ['feedback' => 'Cari feedback', 'beta_testers' => 'Cari beta tester', 'early_customers' => 'Cari early customer', 'support' => 'Cari dukungan'],
        ]);
    }
}
