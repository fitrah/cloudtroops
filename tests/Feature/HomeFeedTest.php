<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeFeedTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_shows_mixed_articles_and_products(): void
    {
        $user = User::factory()->create();
        Article::create([
            'user_id' => $user->id,
            'title' => 'Catatan Belajar Minggu Ini',
            'slug' => 'catatan-belajar',
            'body' => 'Isi artikel',
            'category' => 'belajar-bareng',
            'status' => 'published',
            'published_at' => now(),
        ]);
        Product::create([
            'user_id' => $user->id,
            'name' => 'Warung Pintar',
            'slug' => 'warung-pintar',
            'tagline' => 'Aplikasi warung',
            'description' => 'Deskripsi',
            'category' => 'SaaS',
            'stage' => 'beta',
            'goal' => 'feedback',
            'publication_status' => 'published',
            'owner_name' => 'Founder',
            'owner_email' => 'founder@example.com',
        ]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Catatan Belajar Minggu Ini')
            ->assertSee('Warung Pintar')
            ->assertSee('Feed komunitas');
    }

    public function test_type_filter_shows_only_articles_or_products(): void
    {
        $user = User::factory()->create();
        Article::create([
            'user_id' => $user->id,
            'title' => 'Judul Artikel Unik',
            'slug' => 'judul-artikel-unik',
            'body' => 'Isi',
            'category' => 'diskusi',
            'status' => 'published',
            'published_at' => now(),
        ]);
        Product::create([
            'user_id' => $user->id,
            'name' => 'Produk Unik Sekali',
            'slug' => 'produk-unik',
            'tagline' => 'Tagline',
            'description' => 'Deskripsi',
            'category' => 'SaaS',
            'stage' => 'live',
            'goal' => 'feedback',
            'publication_status' => 'published',
            'owner_name' => 'Founder',
            'owner_email' => 'founder@example.com',
        ]);

        $this->get('/?type=artikel')
            ->assertOk()
            ->assertSee('Judul Artikel Unik')
            ->assertDontSee('Produk Unik Sekali');

        $this->get('/?type=produk')
            ->assertOk()
            ->assertSee('Produk Unik Sekali')
            ->assertDontSee('Judul Artikel Unik');
    }

    public function test_top_sort_puts_higher_score_article_first(): void
    {
        $user = User::factory()->create();
        $popular = Article::create([
            'user_id' => $user->id,
            'title' => 'Artikel Populer',
            'slug' => 'artikel-populer',
            'body' => 'Isi',
            'category' => 'diskusi',
            'status' => 'published',
            'published_at' => now()->subDays(2),
            'likes_count' => 10,
            'comments_count' => 4,
        ]);
        Article::create([
            'user_id' => $user->id,
            'title' => 'Artikel Baru Sepi',
            'slug' => 'artikel-baru-sepi',
            'body' => 'Isi',
            'category' => 'diskusi',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/artikel?sort=top')
            ->assertOk()
            ->assertSeeInOrder(['Artikel Populer', 'Artikel Baru Sepi']);
    }

    public function test_category_filter_on_articles_page(): void
    {
        $user = User::factory()->create();
        Article::create([
            'user_id' => $user->id,
            'title' => 'Tips Deploy Laravel',
            'slug' => 'tips-deploy-laravel',
            'body' => 'Isi',
            'category' => 'tips-tools',
            'status' => 'published',
            'published_at' => now(),
        ]);
        Article::create([
            'user_id' => $user->id,
            'title' => 'Cerita Gagal Rilis',
            'slug' => 'cerita-gagal-rilis',
            'body' => 'Isi',
            'category' => 'studi-kasus',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->get('/artikel?category=tips-tools')
            ->assertOk()
            ->assertSee('Tips Deploy Laravel')
            ->assertDontSee('Cerita Gagal Rilis');
    }

    public function test_products_directory_still_filters_by_stage_and_goal(): void
    {
        $user = User::factory()->create();
        Product::create(['user_id' => $user->id, 'name' => 'Beta CRM', 'slug' => 'beta-crm', 'tagline' => 'CRM beta', 'description' => 'Beta', 'category' => 'SaaS', 'stage' => 'beta', 'goal' => 'feedback', 'publication_status' => 'published', 'owner_name' => 'F', 'owner_email' => 'f@example.com']);
        Product::create(['user_id' => $user->id, 'name' => 'Live POS', 'slug' => 'live-pos', 'tagline' => 'POS live', 'description' => 'Live', 'category' => 'POS', 'stage' => 'live', 'goal' => 'early_customers', 'publication_status' => 'published', 'owner_name' => 'F', 'owner_email' => 'f@example.com']);

        $this->get('/produk?stage=live&goal=early_customers')
            ->assertOk()
            ->assertSee('Live POS')
            ->assertDontSee('Beta CRM');
    }
}
