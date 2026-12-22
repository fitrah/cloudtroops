<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCommunityModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_hide_article_and_public_cannot_see_it(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $author = User::factory()->create();
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Artikel Bermasalah',
            'slug' => 'artikel-bermasalah',
            'body' => 'Isi',
            'category' => 'diskusi',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'status' => 'hidden',
            'moderation_note' => 'Melanggar aturan komunitas',
        ])->assertRedirect();

        $this->assertDatabaseHas('articles', ['id' => $article->id, 'status' => 'hidden', 'moderation_note' => 'Melanggar aturan komunitas']);

        auth()->logout();
        $this->get(route('articles.show', $article))->assertNotFound();
        $this->get(route('articles.index'))->assertOk()->assertDontSee('Artikel Bermasalah');
    }

    public function test_non_admin_cannot_moderate_articles_or_reports(): void
    {
        $user = User::factory()->create();
        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Artikel',
            'slug' => 'artikel',
            'body' => 'Isi',
            'category' => 'diskusi',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $report = Report::create([
            'user_id' => $user->id,
            'reportable_type' => Article::class,
            'reportable_id' => $article->id,
            'reason' => 'spam',
        ]);

        $this->actingAs($user)->get(route('admin.index'))->assertForbidden();
        $this->actingAs($user)->put(route('admin.articles.update', $article), ['status' => 'hidden'])->assertForbidden();
        $this->actingAs($user)->put(route('admin.reports.update', $report), ['status' => 'resolved'])->assertForbidden();
    }

    public function test_admin_can_hide_comment_and_counters_stay_consistent(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $author = User::factory()->create();
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Artikel Komentar',
            'slug' => 'artikel-komentar',
            'body' => 'Isi',
            'category' => 'diskusi',
            'status' => 'published',
            'published_at' => now(),
            'comments_count' => 1,
        ]);
        $comment = ArticleComment::create([
            'article_id' => $article->id,
            'user_id' => $author->id,
            'body' => 'Komentar tidak pantas',
            'status' => 'published',
        ]);

        $this->actingAs($admin)->put(route('admin.comments.update', $comment), ['status' => 'hidden'])->assertRedirect();
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'comments_count' => 0]);

        $this->actingAs($admin)->put(route('admin.comments.update', $comment), ['status' => 'published'])->assertRedirect();
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'comments_count' => 1]);
    }

    public function test_admin_can_resolve_report(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $user = User::factory()->create();
        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Artikel Dilaporkan',
            'slug' => 'artikel-dilaporkan',
            'body' => 'Isi',
            'category' => 'diskusi',
            'status' => 'published',
            'published_at' => now(),
        ]);
        $report = Report::create([
            'user_id' => $user->id,
            'reportable_type' => Article::class,
            'reportable_id' => $article->id,
            'reason' => 'hak-cipta',
        ]);

        $this->actingAs($admin)->put(route('admin.reports.update', $report), ['status' => 'resolved'])->assertRedirect();
        $this->assertDatabaseHas('reports', ['id' => $report->id, 'status' => 'resolved']);
    }
}
