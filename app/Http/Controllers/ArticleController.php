<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Tag;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $sort = $request->query('sort') === 'top' ? 'top' : 'latest';
        $category = (string) $request->query('category', '');
        if (! array_key_exists($category, Article::CATEGORIES)) {
            $category = '';
        }
        $q = trim((string) $request->query('q', ''));

        $query = Article::query()->published()->with(['user', 'tags'])
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($q, fn ($query) => $query->where(fn ($inner) => $inner
                ->where('title', 'ilike', "%{$q}%")
                ->orWhere('excerpt', 'ilike', "%{$q}%")
                ->orWhere('body', 'ilike', "%{$q}%")));

        if ($sort === 'top') {
            $query->popular();
        } else {
            $query->latest('published_at');
        }

        return view('articles.index', [
            'articles' => $query->paginate(9)->withQueryString(),
            'categories' => Article::CATEGORIES,
            'category' => $category,
            'sort' => $sort,
            'q' => $q,
        ]);
    }

    public function show(Request $request, Article $article): View
    {
        $user = $request->user();
        $canManage = $user && ($article->user_id === $user->id || $user->is_admin);
        abort_unless($article->isPublished() || $canManage, 404);

        if ($article->isPublished()) {
            $article->increment('views_count');
        }

        $article->load(['user', 'tags', 'product' => fn ($query) => $query->where('publication_status', 'published')]);
        $comments = $article->comments()->visible()->with('user')->oldest()->get();
        $liked = $user ? $article->likes()->where('user_id', $user->id)->exists() : false;
        $bookmarked = $user ? $article->bookmarks()->where('user_id', $user->id)->exists() : false;
        $related = Article::query()->published()->where('category', $article->category)
            ->where('id', '!=', $article->id)->with('user')->latest('published_at')->limit(3)->get();

        return view('articles.show', [
            'article' => $article,
            'comments' => $comments,
            'liked' => $liked,
            'bookmarked' => $bookmarked,
            'related' => $related,
            'canManage' => (bool) $canManage,
            'canEdit' => (bool) ($user && $article->user_id === $user->id),
        ]);
    }

    public function create(): View
    {
        return view('articles.create', [
            'article' => new Article(['category' => array_key_first(Article::CATEGORIES)]),
            'categories' => Article::CATEGORIES,
            'products' => Auth::user()->products()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['user_id'] = Auth::id();
        $data['slug'] = $this->uniqueSlug($data['title']);
        $data['status'] = $data['status'] ?? 'draft';
        $data['published_at'] = $data['status'] === 'published' ? now() : null;
        $data['excerpt'] = filled($data['excerpt'] ?? null)
            ? $data['excerpt']
            : Str::limit($this->plainText($data['body']), 180);
        $tagIds = $this->resolveTagIds($data['tags'] ?? null);
        unset($data['tags']);
        $data = $this->applyCover($request, $data);

        $article = Article::create($data);
        $article->tags()->sync($tagIds);

        return redirect()->route('articles.show', $article)
            ->with('status', $article->status === 'published' ? 'Artikel berhasil dipublikasikan.' : 'Draft artikel berhasil disimpan.');
    }

    public function edit(Article $article): View
    {
        $this->authorizeOwner($article);

        return view('articles.edit', [
            'article' => $article->load('tags'),
            'categories' => Article::CATEGORIES,
            'products' => Auth::user()->products()->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Article $article): RedirectResponse
    {
        $this->authorizeOwner($article);

        $data = $this->validatedData($request);
        $newStatus = $data['status'] ?? null;
        if ($newStatus === null) {
            unset($data['status']);
        } else {
            $data['published_at'] = $newStatus === 'published' ? ($article->published_at ?? now()) : null;
            if ($newStatus === 'published') {
                $data['moderation_note'] = null;
            }
        }
        if ($data['title'] !== $article->title) {
            $data['slug'] = $this->uniqueSlug($data['title'], $article->id);
        }
        if (blank($data['excerpt'] ?? null)) {
            $data['excerpt'] = Str::limit($this->plainText($data['body']), 180);
        }
        $tagIds = $this->resolveTagIds($data['tags'] ?? null);
        unset($data['tags']);
        $data = $this->applyCover($request, $data, $article);

        $article->update($data);
        $article->tags()->sync($tagIds);

        return redirect()->route('articles.show', $article)->with('status', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        $this->authorizeOwner($article);
        if ($article->cover_path) {
            Storage::disk('public')->delete($article->cover_path);
        }
        $article->delete();

        return redirect()->route('dashboard')->with('status', 'Artikel berhasil dihapus.');
    }

    public function preview(Request $request): JsonResponse
    {
        $data = $request->validate(['body' => ['nullable', 'string', 'max:60000']]);
        $body = (string) ($data['body'] ?? '');
        $html = trim($body) === ''
            ? '<p class="muted">Belum ada isi untuk dipratinjau.</p>'
            : Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);

        return response()->json(['html' => $html]);
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $request->validate(['image' => ['required', 'image', 'max:2048']]);
        $path = $request->file('image')->store('articles/inline', 'public');

        return response()->json(['url' => asset('storage/'.$path)]);
    }

    public function like(Request $request, Article $article): RedirectResponse
    {
        abort_unless($article->isPublished(), 404);
        $like = $article->likes()->firstOrCreate(['user_id' => $request->user()->id]);

        if ($like->wasRecentlyCreated) {
            $article->increment('likes_count');
        } else {
            $like->delete();
            $article->decrement('likes_count');
        }

        return back();
    }

    public function bookmark(Request $request, Article $article): RedirectResponse
    {
        abort_unless($article->isPublished(), 404);
        $bookmark = $article->bookmarks()->firstOrCreate(['user_id' => $request->user()->id]);

        if ($bookmark->wasRecentlyCreated) {
            $article->increment('bookmarks_count');
        } else {
            $bookmark->delete();
            $article->decrement('bookmarks_count');
        }

        return back();
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:200'],
            'category' => ['required', Rule::in(array_keys(Article::CATEGORIES))],
            'tags' => ['nullable', 'string', 'max:255'],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'body' => ['required', 'string', 'max:60000'],
            'product_id' => ['nullable', 'integer', Rule::exists('products', 'id')->where(fn ($query) => $query->where('user_id', Auth::id()))],
            'cover' => ['nullable', 'image', 'max:2048'],
            'remove_cover' => ['nullable', 'boolean'],
            'status' => ['nullable', 'in:draft,published'],
        ]);
    }

    private function applyCover(Request $request, array $data, ?Article $article = null): array
    {
        unset($data['cover'], $data['remove_cover']);

        if ($request->boolean('remove_cover') && $article?->cover_path) {
            Storage::disk('public')->delete($article->cover_path);
            $data['cover_path'] = null;
        }

        if ($request->hasFile('cover')) {
            if ($article?->cover_path) {
                Storage::disk('public')->delete($article->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('articles/covers', 'public');
        }

        return $data;
    }

    private function resolveTagIds(?string $input): array
    {
        return collect(explode(',', (string) $input))
            ->map(fn ($tag) => ltrim(trim($tag), '#'))
            ->filter(fn ($tag) => $tag !== '' && mb_strlen($tag) <= 40)
            ->unique(fn ($tag) => mb_strtolower($tag))
            ->take(10)
            ->values()
            ->map(function ($name) {
                $slug = Str::slug($name);

                return $slug === '' ? null : Tag::firstOrCreate(['slug' => $slug], ['name' => $name])->id;
            })
            ->filter()
            ->values()
            ->all();
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($title) ?: 'artikel';
        $baseSlug = Str::limit($baseSlug, 200, '');
        $slug = $baseSlug;
        $i = 2;
        while (Article::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $baseSlug.'-'.$i++;
        }

        return $slug;
    }

    private function plainText(string $body): string
    {
        $html = Str::markdown($body, ['html_input' => 'strip', 'allow_unsafe_links' => false]);

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5)));
    }

    private function authorizeOwner(Article $article): void
    {
        abort_unless(Auth::check() && $article->user_id === Auth::id(), 403);
    }
}
