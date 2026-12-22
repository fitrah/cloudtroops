<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticlePublishingTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_member_can_publish_article_with_tags(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('articles.store'), [
            'title' => 'Belajar Laravel dari Nol',
            'category' => 'belajar-bareng',
            'tags' => 'laravel, pemula',
            'body' => "## Pendahuluan\n\nIsi artikel **tebal**.",
            'status' => 'published',
        ]);

        $article = Article::firstOrFail();
        $response->assertRedirect(route('articles.show', $article));
        $this->assertDatabaseHas('articles', [
            'id' => $article->id,
            'user_id' => $user->id,
            'slug' => 'belajar-laravel-dari-nol',
            'status' => 'published',
            'category' => 'belajar-bareng',
        ]);
        $this->assertNotNull($article->published_at);
        $this->assertCount(2, $article->tags);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Belajar Laravel dari Nol')
            ->assertSee('<strong>tebal</strong>', false);
    }

    public function test_guest_and_unverified_user_cannot_publish(): void
    {
        $this->get(route('articles.create'))->assertRedirect(route('login'));
        $this->post(route('articles.store'), [])->assertRedirect(route('login'));

        $unverified = User::factory()->unverified()->create();
        $this->actingAs($unverified)->get(route('articles.create'))->assertRedirect(route('verification.notice'));
        $this->actingAs($unverified)->post(route('articles.store'), [
            'title' => 'Coba',
            'category' => 'diskusi',
            'body' => 'Isi',
            'status' => 'published',
        ])->assertRedirect(route('verification.notice'));
        $this->assertDatabaseCount('articles', 0);
    }

    public function test_only_author_can_edit_or_delete_article(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Artikel Saya',
            'slug' => 'artikel-saya',
            'body' => 'Isi artikel',
            'category' => 'tips-tools',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->actingAs($other)->get(route('articles.edit', $article))->assertForbidden();
        $this->actingAs($other)->put(route('articles.update', $article), [
            'title' => 'Dibajak',
            'category' => 'tips-tools',
            'body' => 'Isi',
            'status' => 'published',
        ])->assertForbidden();

        $this->actingAs($author)->put(route('articles.update', $article), [
            'title' => 'Artikel Saya (Revisi)',
            'category' => 'tips-tools',
            'body' => 'Isi artikel yang sudah direvisi',
            'status' => 'published',
        ])->assertRedirect();

        $this->assertDatabaseHas('articles', ['id' => $article->id, 'title' => 'Artikel Saya (Revisi)']);
    }

    public function test_draft_is_hidden_from_public_but_visible_to_owner(): void
    {
        $author = User::factory()->create();
        $article = Article::create([
            'user_id' => $author->id,
            'title' => 'Masih Draft',
            'slug' => 'masih-draft',
            'body' => 'Belum siap',
            'category' => 'diskusi',
            'status' => 'draft',
        ]);

        $this->get(route('articles.show', $article))->assertNotFound();
        $this->get(route('articles.index'))->assertOk()->assertDontSee('Masih Draft');
        $this->actingAs($author)->get(route('articles.show', $article))->assertOk()->assertSee('Masih Draft');
    }

    public function test_markdown_rendering_strips_raw_html(): void
    {
        $user = User::factory()->create();
        $article = Article::create([
            'user_id' => $user->id,
            'title' => 'Aman',
            'slug' => 'aman',
            'body' => "<script>alert('xss')</script>\n\nHalo **komunitas**",
            'category' => 'diskusi',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertDontSee("<script>alert('xss')</script>", false)
            ->assertSee('<strong>komunitas</strong>', false);
    }

    public function test_member_can_preview_markdown(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->postJson(route('articles.preview'), ['body' => '**Halo** dunia'])
            ->assertOk()
            ->assertJsonFragment(['html' => "<p><strong>Halo</strong> dunia</p>\n"]);
    }

    public function test_suspended_member_cannot_publish_or_comment(): void
    {
        $user = User::factory()->create(['is_suspended' => true]);

        $this->actingAs($user)->get(route('articles.create'))->assertForbidden();
        $this->actingAs($user)->post(route('articles.store'), [
            'title' => 'Spam',
            'category' => 'diskusi',
            'body' => 'Spam',
            'status' => 'published',
        ])->assertForbidden();
        $this->assertDatabaseCount('articles', 0);
    }
}
