<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardFeedbackTest extends TestCase
{
    use RefreshDatabase;

    public function test_founder_dashboard_shows_and_filters_owned_feedback(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $product = Product::create(['user_id'=>$owner->id,'name'=>'Owner App','slug'=>'owner-app','tagline'=>'Owned','description'=>'Owned app','category'=>'SaaS','stage'=>'beta','goal'=>'feedback','owner_name'=>'Owner','owner_email'=>'owner@example.com']);
        $otherProduct = Product::create(['user_id'=>$other->id,'name'=>'Other App','slug'=>'other-app','tagline'=>'Other','description'=>'Other app','category'=>'SaaS','stage'=>'beta','goal'=>'feedback','owner_name'=>'Other','owner_email'=>'other@example.com']);
        Feedback::create(['product_id'=>$product->id,'name'=>'Rina','rating'=>5,'liked'=>'Sangat jelas','willingness'=>'yes']);
        Feedback::create(['product_id'=>$product->id,'name'=>'Budi','rating'=>2,'confusing'=>'Masih bingung','willingness'=>'no']);
        Feedback::create(['product_id'=>$otherProduct->id,'name'=>'Hidden','rating'=>5,'liked'=>'Rahasia','willingness'=>'yes']);

        $this->actingAs($owner)->get('/dashboard?willingness=yes')
            ->assertOk()
            ->assertSee('Rina')
            ->assertSee('Owner App')
            ->assertDontSee('Hidden');
    }
}
