<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleComment;
use App\Models\Report;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleInteractionTest extends TestCase
{
    use RefreshDatabase;

    private function makeArticle(array $overrides = []): Article
    {
        $author = User::factory()->create();

        return Article::create(array_merge([
            'user_id' => $author->id,
            'title' => 'Artikel Komunitas',
            'slug' => 'artikel-komunitas-'.uniqid(),
            'body' => 'Isi artikel komunitas',
            'category' => 'belajar-bareng',
            'status' => 'published',
            'published_at' => now(),
        ], $overrides));
    }

    public function test_like_and_bookmark_toggle(): void
    {
        $article = $this->makeArticle();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('articles.like', $article))->assertRedirect();
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'likes_count' => 1]);
        $this->assertDatabaseCount('article_likes', 1);

        $this->actingAs($user)->post(route('articles.like', $article))->assertRedirect();
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'likes_count' => 0]);
        $this->assertDatabaseCount('article_likes', 0);

        $this->actingAs($user)->post(route('articles.bookmark', $article))->assertRedirect();
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'bookmarks_count' => 1]);
        $this->assertDatabaseCount('article_bookmarks', 1);
    }

    public function test_guest_cannot_like_or_comment(): void
    {
        $article = $this->makeArticle();

        $this->post(route('articles.like', $article))->assertRedirect(route('login'));
        $this->post(route('articles.comments.store', $article), ['body' => 'Halo'])->assertRedirect(route('login'));
    }

    public function test_verified_member_can_comment_and_delete_own_comment(): void
    {
        $article = $this->makeArticle();
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('articles.comments.store', $article), ['body' => 'Mantap, terima kasih!'])
            ->assertRedirect();
        $this->assertDatabaseHas('article_comments', ['article_id' => $article->id, 'user_id' => $user->id, 'status' => 'published']);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'comments_count' => 1]);

        $comment = ArticleComment::firstOrFail();
        $this->actingAs($user)->delete(route('comments.destroy', $comment))->assertRedirect();
        $this->assertDatabaseCount('article_comments', 0);
        $this->assertDatabaseHas('articles', ['id' => $article->id, 'comments_count' => 0]);
    }

    public function test_unverified_member_cannot_comment(): void
    {
        $article = $this->makeArticle();
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)->post(route('articles.comments.store', $article), ['body' => 'Halo'])
            ->assertRedirect(route('verification.notice'));
        $this->assertDatabaseCount('article_comments', 0);
    }

    public function test_report_article_is_deduplicated_per_user(): void
    {
        $article = $this->makeArticle();
        $user = User::factory()->create();
        $payload = [
            'type' => 'article',
            'id' => $article->id,
            'reason' => 'spam',
            'details' => 'Promosi berulang',
        ];

        $this->actingAs($user)->post(route('reports.store'), $payload)->assertRedirect();
        $this->actingAs($user)->post(route('reports.store'), $payload)->assertRedirect();

        $this->assertDatabaseCount('reports', 1);
        $report = Report::firstOrFail();
        $this->assertSame(Article::class, $report->reportable_type);
        $this->assertSame('open', $report->status);
    }

    public function test_report_comment_creates_report(): void
    {
        $article = $this->makeArticle();
        $author = $article->user;
        $comment = $article->comments()->create(['user_id' => $author->id, 'body' => 'Komentar', 'status' => 'published']);
        $reporter = User::factory()->create();

        $this->actingAs($reporter)->post(route('reports.store'), [
            'type' => 'comment',
            'id' => $comment->id,
            'reason' => 'menyinggung',
        ])->assertRedirect();

        $this->assertDatabaseHas('reports', [
            'user_id' => $reporter->id,
            'reportable_type' => ArticleComment::class,
            'reportable_id' => $comment->id,
            'reason' => 'menyinggung',
        ]);
    }
}
