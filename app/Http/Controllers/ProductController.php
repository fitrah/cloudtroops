<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()->where('publication_status', 'published')->withCount('feedback')->latest();

        if ($search = $request->string('q')->trim()->toString()) {
            $query->where(fn ($q) => $q
                ->where('name', 'ilike', "%{$search}%")
                ->orWhere('tagline', 'ilike', "%{$search}%")
                ->orWhere('description', 'ilike', "%{$search}%")
                ->orWhere('category', 'ilike', "%{$search}%"));
        }

        if ($stage = $request->string('stage')->trim()->toString()) {
            $query->where('stage', $stage);
        }

        if ($goal = $request->string('goal')->trim()->toString()) {
            $query->where('goal', $goal);
        }

        return view('products.index', [
            'products' => $query->paginate(9)->withQueryString(),
            'featured' => Product::query()->where('publication_status', 'published')->orderByDesc('upvotes_count')->limit(3)->get(),
            'stageOptions' => ['idea' => 'Idea', 'prototype' => 'Prototype', 'beta' => 'Beta', 'live' => 'Live'],
            'goalOptions' => ['feedback' => 'Cari feedback', 'beta_testers' => 'Cari beta tester', 'early_customers' => 'Cari early customer', 'support' => 'Cari dukungan'],
        ]);
    }

    public function create(): View
    {
        return view('products.create', ['product' => new Product]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = $this->uniqueSlug($data['name']);
        $data['user_id'] = Auth::id();
        $data['publication_status'] = $data['publication_status'] ?? 'published';
        $data['published_at'] = $data['publication_status'] === 'published' ? now() : null;
        $data = $this->normalizeTagsAndUploads($request, $data);

        $product = Product::create($data);

        return redirect()->route('products.show', $product)->with('status', 'Produk berhasil dipublikasikan.');
    }

    public function show(Product $product): View
    {
        abort_unless($product->publication_status === 'published' || (Auth::check() && ($product->user_id === Auth::id() || Auth::user()->is_admin)), 404);
        $product->increment('views_count');

        return view('products.show', [
            'product' => $product->load(['feedback' => fn ($q) => $q->latest()->limit(8)]),
        ]);
    }

    public function edit(Product $product): View
    {
        $this->authorizeOwner($product);
        return view('products.edit', ['product' => $product]);
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($product);
        $data = $this->validatedData($request);
        $data['publication_status'] = $data['publication_status'] ?? $product->publication_status;
        if ($product->publication_status === 'rejected' && $data['publication_status'] === 'published') {
            $data['moderation_note'] = null;
        }
        $data['published_at'] = $data['publication_status'] === 'published' ? ($product->published_at ?? now()) : null;
        if ($data['name'] !== $product->name) {
            $data['slug'] = $this->uniqueSlug($data['name'], $product->id);
        }
        $data = $this->normalizeTagsAndUploads($request, $data, $product);
        $product->update($data);

        return redirect()->route('dashboard')->with('status', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->authorizeOwner($product);
        if ($product->logo_path) Storage::disk('public')->delete($product->logo_path);
        foreach (($product->screenshot_paths ?? []) as $path) Storage::disk('public')->delete($path);
        $product->delete();

        return redirect()->route('dashboard')->with('status', 'Produk berhasil dihapus.');
    }

    public function upvote(Product $product): RedirectResponse
    {
        $product->increment('upvotes_count');
        return back()->with('status', 'Terima kasih sudah mendukung produk ini.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'tagline' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'category' => ['required', 'string', 'max:80'],
            'stage' => ['required', 'in:idea,prototype,beta,live'],
            'goal' => ['required', 'in:feedback,beta_testers,early_customers,support'],
            'publication_status' => ['nullable', 'in:draft,published'],
            'website_url' => ['nullable', 'url', 'max:255'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'support_url' => ['nullable', 'url', 'max:255'],
            'owner_name' => ['required', 'string', 'max:120'],
            'owner_email' => ['required', 'email', 'max:160'],
            'tags' => ['nullable', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'screenshots.*' => ['nullable', 'image', 'max:4096'],
        ]);
    }

    private function normalizeTagsAndUploads(Request $request, array $data, ?Product $product = null): array
    {
        $data['tags'] = collect(explode(',', $data['tags'] ?? ''))->map(fn ($tag) => trim($tag))->filter()->values()->all();
        unset($data['logo'], $data['screenshots']);

        if ($request->hasFile('logo')) {
            if ($product?->logo_path) Storage::disk('public')->delete($product->logo_path);
            $data['logo_path'] = $request->file('logo')->store('products/logos', 'public');
        }

        if ($request->hasFile('screenshots')) {
            foreach (($product?->screenshot_paths ?? []) as $path) Storage::disk('public')->delete($path);
            $data['screenshot_paths'] = collect($request->file('screenshots'))->take(5)->map(fn ($file) => $file->store('products/screenshots', 'public'))->all();
        }

        return $data;
    }

    private function uniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name) ?: 'produk';
        $slug = $baseSlug;
        $i = 2;
        while (Product::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $baseSlug.'-'.$i++;
        }
        return $slug;
    }

    private function authorizeOwner(Product $product): void
    {
        abort_unless(Auth::check() && $product->user_id === Auth::id(), 403);
    }
}
