<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\ArticleComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, Article $article): RedirectResponse
    {
        abort_unless($article->isPublished(), 404);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:3000'],
        ]);

        $article->comments()->create([
            'user_id' => $request->user()->id,
            'body' => trim($data['body']),
            'status' => 'published',
        ]);
        $article->increment('comments_count');

        return back()->with('status', 'Komentar berhasil dikirim.');
    }

    public function destroy(Request $request, ArticleComment $comment): RedirectResponse
    {
        $user = $request->user();
        abort_unless($user && ($comment->user_id === $user->id || $user->is_admin), 403);

        $article = $comment->article;
        if ($article && $comment->status === 'published') {
            $article->decrement('comments_count');
        }
        $comment->delete();

        return back()->with('status', 'Komentar berhasil dihapus.');
    }
}
