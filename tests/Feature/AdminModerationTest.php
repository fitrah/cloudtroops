<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_hide_product_and_hidden_product_is_not_public(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);
        $owner = User::factory()->create();
        $product = Product::create(['user_id'=>$owner->id,'name'=>'Moderated App','slug'=>'moderated-app','tagline'=>'Owned','description'=>'Owned app','category'=>'SaaS','stage'=>'beta','goal'=>'feedback','publication_status'=>'published','owner_name'=>'Owner','owner_email'=>'owner@example.com']);

        $this->actingAs($admin)->put(route('admin.products.update', $product), [
            'publication_status' => 'hidden',
            'moderation_note' => 'Needs review',
        ])->assertRedirect();

        $this->assertDatabaseHas('products', ['id'=>$product->id, 'publication_status'=>'hidden']);
        auth()->logout();
        $this->get(route('products.show', $product))->assertNotFound();
    }
}
