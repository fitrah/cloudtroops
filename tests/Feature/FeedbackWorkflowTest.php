<?php

namespace Tests\Feature;

use App\Models\Feedback;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FeedbackWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_founder_can_update_feedback_workflow_and_export_csv(): void
    {
        $owner = User::factory()->create();
        $product = Product::create(['user_id'=>$owner->id,'name'=>'Workflow App','slug'=>'workflow-app','tagline'=>'Owned','description'=>'Owned app','category'=>'SaaS','stage'=>'beta','goal'=>'feedback','publication_status'=>'published','owner_name'=>'Owner','owner_email'=>'owner@example.com']);
        $feedback = Feedback::create(['product_id'=>$product->id,'name'=>'Rina','rating'=>5,'liked'=>'Bagus','willingness'=>'yes']);

        $this->actingAs($owner)->put(route('feedback.update', [$product, $feedback]), [
            'status' => 'planned',
            'founder_note' => 'Masuk roadmap',
        ])->assertRedirect();

        $this->assertDatabaseHas('feedback', ['id'=>$feedback->id, 'status'=>'planned', 'founder_note'=>'Masuk roadmap']);
        $this->actingAs($owner)->get(route('feedback.export'))->assertOk()->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }
}
