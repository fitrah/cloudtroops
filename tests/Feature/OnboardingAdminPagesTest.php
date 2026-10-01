<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OnboardingAdminPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_verified_founder_without_product_is_sent_to_onboarding_after_login(): void
    {
        $user = User::factory()->create(['email_verified_at' => now(), 'password' => bcrypt('password')]);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('onboarding'));

        $this->actingAs($user)->get(route('onboarding'))
            ->assertOk()
            ->assertSee('Lengkapi produk pertama')
            ->assertSee('Buat produk pertama');
    }

    public function test_admin_can_filter_products_and_suspend_user(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $founder = User::factory()->create(['name' => 'Founder Spam']);
        Product::create([
            'user_id' => $founder->id,
            'name' => 'Spam Tool',
            'slug' => 'spam-tool',
            'tagline' => 'Suspicious',
            'description' => 'Needs moderation',
            'category' => 'SaaS',
            'stage' => 'beta',
            'goal' => 'feedback',
            'publication_status' => 'draft',
            'owner_name' => 'Founder Spam',
            'owner_email' => 'spam@example.com',
        ]);

        $this->actingAs($admin)->get(route('admin.index', ['q' => 'Spam', 'status' => 'draft']))
            ->assertOk()
            ->assertSee('Spam Tool')
            ->assertSee('Founder/User management');

        $this->actingAs($admin)->put(route('admin.users.update', $founder), [
            'is_suspended' => '1',
            'suspension_note' => 'Spam report',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $founder->id,
            'is_suspended' => true,
            'suspension_note' => 'Spam report',
        ]);
    }

    public function test_public_legal_pages_are_available(): void
    {
        $this->get(route('pages.terms'))->assertOk()->assertSee('Terms of Use');
        $this->get(route('pages.privacy'))->assertOk()->assertSee('Privacy Policy');
        $this->get(route('pages.disclaimer'))->assertOk()->assertSee('Dukungan bukan investasi');
        $this->get(route('pages.contact'))->assertOk()->assertSee('Contact CloudTroops');
    }
}
