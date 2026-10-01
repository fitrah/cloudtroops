<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductDiscoveryTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_can_filter_products_by_stage_and_goal(): void
    {
        $user = User::factory()->create();
        Product::create(['user_id'=>$user->id,'name'=>'Beta CRM','slug'=>'beta-crm','tagline'=>'CRM beta','description'=>'Beta product','category'=>'SaaS','stage'=>'beta','goal'=>'feedback','owner_name'=>'Founder','owner_email'=>'founder@example.com']);
        Product::create(['user_id'=>$user->id,'name'=>'Live POS','slug'=>'live-pos','tagline'=>'POS live','description'=>'Live product','category'=>'POS','stage'=>'live','goal'=>'early_customers','owner_name'=>'Founder','owner_email'=>'founder@example.com']);

        $this->get('/?stage=live&goal=early_customers')
            ->assertOk()
            ->assertSee('Live POS')
            ->assertDontSee('Beta CRM');
    }
}
