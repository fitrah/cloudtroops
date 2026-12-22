<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Product;
use App\Models\Report;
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
                ->orWhere('owner_email', 'ilike', "%{$term}%")) )
            ->latest()
            ->paginate(12)
            ->withQueryString();

        $articleStatus = $request->string('article_status')->trim()->toString();
        $articleSearch = $request->string('article_q')->trim()->toString();

        $articles = Article::query()
            ->with('user')
            ->when(in_array($articleStatus, Article::STATUSES, true), fn ($q) => $q->where('status', $articleStatus))
            ->when($articleSearch !== '', fn ($q) => $q->where(fn ($inner) => $inner
                ->where('title', 'ilike', "%{$articleSearch}%")
                ->orWhereHas('user', fn ($user) => $user
                    ->where('name', 'ilike', "%{$articleSearch}%")
                    ->orWhere('username', 'ilike', "%{$articleSearch}%")
                    ->orWhere('email', 'ilike', "%{$articleSearch}%"))))
            ->latest()
            ->paginate(10, ['*'], 'articles_page')
            ->withQueryString();

        $reports = Report::query()
            ->with(['user', 'reportable'])
            ->latest()
            ->paginate(10, ['*'], 'reports_page')
            ->withQueryString();

        return view('admin.index', [
            'products' => $products,
            'usersCount' => User::count(),
            'productsCount' => Product::count(),
            'pendingCount' => Product::whereIn('publication_status', ['draft', 'rejected'])->count(),
            'articlesCount' => Article::count(),
            'openReportsCount' => Report::where('status', 'open')->count(),
            'articles' => $articles,
            'reports' => $reports,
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

    public function updateArticle(Request $request, Article $article): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'status' => ['required', 'in:draft,published,hidden,rejected'],
            'moderation_note' => ['nullable', 'string', 'max:2000'],
        ]);

        if ($data['status'] === 'published' && $article->status !== 'published') {
            $data['published_at'] = now();
        } elseif ($data['status'] !== 'published') {
            $data['published_at'] = null;
        }
        $article->update($data);

        return back()->with('status', 'Status artikel diperbarui.');
    }

    public function updateComment(Request $request, ArticleComment $comment): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'status' => ['required', 'in:published,hidden'],
        ]);

        $previous = $comment->status;
        $comment->update(['status' => $data['status']]);
        $article = $comment->article;

        if ($article && $previous !== $comment->status) {
            if ($comment->status === 'hidden' && $previous === 'published') {
                $article->decrement('comments_count');
            } elseif ($comment->status === 'published' && $previous === 'hidden') {
                $article->increment('comments_count');
            }
        }

        return back()->with('status', 'Status komentar diperbarui.');
    }

    public function updateReport(Request $request, Report $report): RedirectResponse
    {
        $this->ensureAdmin();

        $data = $request->validate([
            'status' => ['required', 'in:open,resolved,dismissed'],
        ]);
        $report->update($data);

        return back()->with('status', 'Status laporan diperbarui.');
    }

    private function ensureAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->is_admin, 403);
    }
}
