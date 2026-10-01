<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index(Request $request): View
    {
        $this->ensureAdmin();

        $products = Product::query()
            ->with('user')
            ->withCount('feedback')
            ->when($request->string('status')->trim()->toString(), fn ($q, $status) => $q->where('publication_status', $status))
            ->when($request->string('q')->trim()->toString(), fn ($q, $term) => $q->where(fn ($inner) => $inner
                ->where('name', 'ilike', "%{$term}%")
                ->orWhere('owner_name', 'ilike', "%{$term}%")
                ->orWhere('owner_email', 'ilike', "%{$term}%")))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('admin.index', [
            'products' => $products,
            'usersCount' => User::count(),
            'productsCount' => Product::count(),
            'pendingCount' => Product::whereIn('publication_status', ['draft', 'rejected'])->count(),
            'users' => User::query()->withCount('products')->latest()->paginate(10, ['*'], 'users_page')->withQueryString(),
        ]);
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $this->ensureAdmin();

        abort_if($user->is(Auth::user()), 422, 'Admin tidak bisa suspend akun sendiri.');

        $data = $request->validate([
            'is_suspended' => ['nullable', 'boolean'],
            'is_admin' => ['nullable', 'boolean'],
            'suspension_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $user->update([
            'is_suspended' => $request->boolean('is_suspended'),
            'is_admin' => $request->boolean('is_admin'),
            'suspension_note' => $data['suspension_note'] ?? null,
        ]);

        return back()->with('status', 'Status user diperbarui.');
    }

    public function updateProduct(Request $request, Product $product): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'publication_status' => ['required', 'in:draft,published,hidden,rejected'],
            'moderation_note' => ['nullable', 'string', 'max:2000'],
        ]);

        $data['published_at'] = $data['publication_status'] === 'published' ? now() : null;
        $product->update($data);

        return back()->with('status', 'Status produk diperbarui.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->is_admin, 403);
    }
}
