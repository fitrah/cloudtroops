<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class AuthorController extends Controller
{
    public function show(string $username): View
    {
        $author = User::query()->where('username', $username)->firstOrFail();

        $articles = $author->articles()->published()->with(['user', 'tags'])
            ->latest('published_at')->paginate(6)->withQueryString();
        $products = $author->products()->where('publication_status', 'published')
            ->withCount('feedback')->orderByDesc('upvotes_count')->get();

        return view('authors.show', [
            'author' => $author,
            'articles' => $articles,
            'products' => $products,
            'stats' => [
                'articles' => $author->articles()->published()->count(),
                'products' => $products->count(),
                'likes' => (int) $author->articles()->published()->sum('likes_count'),
            ],
        ]);
    }
}
