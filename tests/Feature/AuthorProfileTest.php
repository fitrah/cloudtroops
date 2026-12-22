<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_profile_shows_published_articles_and_products(): void
    {
        $author = User::factory()->create(['username' => 'budi-builder', 'bio' => 'Suka ngulik Laravel']);
        Article::create([
            'user_id' => $author->id,
            'title' => 'Artikel Terbit',
            'slug' => 'artikel-terbit',
            'body' => 'Isi',
            'category' => 'belajar-bareng',
            'status' => 'published',
            'published_at' => now(),
        ]);
        Article::create([
            'user_id' => $author->id,
            'title' => 'Artikel Draft',
            'slug' => 'artikel-draft',
            'body' => 'Isi',
            'category' => 'belajar-bareng',
            'status' => 'draft',
        ]);
        Product::create([
            'user_id' => $author->id,
            'name' => 'Produk Budi',
            'slug' => 'produk-budi',
            'tagline' => 'Tagline',
            'description' => 'Deskripsi',
            'category' => 'SaaS',
            'stage' => 'live',
            'goal' => 'feedback',
            'publication_status' => 'published',
            'owner_name' => 'Budi',
            'owner_email' => 'budi@example.com',
        ]);

        $this->get(route('authors.show', 'budi-builder'))
            ->assertOk()
            ->assertSee('Budi')
            ->assertSee('Suka ngulik Laravel')
            ->assertSee('Artikel Terbit')
            ->assertDontSee('Artikel Draft')
            ->assertSee('Produk Budi');

        $this->get(route('authors.show', 'tidak-ada'))->assertNotFound();
    }

    public function test_member_can_update_username_and_bio_with_validation(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'username' => 'nama-baru',
            'email' => $user->email,
            'bio' => 'Builder lokal',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', ['id' => $user->id, 'username' => 'nama-baru', 'bio' => 'Builder lokal']);

        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'username' => 'admin',
            'email' => $user->email,
        ])->assertSessionHasErrors('username');

        $other = User::factory()->create(['username' => 'sudah-dipakai']);
        $this->actingAs($user)->put(route('profile.update'), [
            'name' => $user->name,
            'username' => 'sudah-dipakai',
            'email' => $user->email,
        ])->assertSessionHasErrors('username');
    }

    public function test_registration_generates_unique_username(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Siti Builder',
            'email' => 'siti@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseHas('users', ['email' => 'siti@example.com', 'username' => 'siti-builder']);

        $this->post(route('logout'));

        $this->post(route('register.store'), [
            'name' => 'Siti Builder',
            'email' => 'siti2@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('verification.notice'));

        $this->assertDatabaseHas('users', ['email' => 'siti2@example.com', 'username' => 'siti-builder-2']);
    }
}
