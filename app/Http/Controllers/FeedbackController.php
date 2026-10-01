<?php

namespace App\Http\Controllers;

use App\Mail\FeedbackReceived;
use App\Models\Feedback;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class FeedbackController extends Controller
{
    public function show(Product $product, Feedback $feedback): View
    {
        $this->authorizeOwnerFeedback($product, $feedback);
        return view('feedback.show', compact('product', 'feedback'));
    }

    public function update(Request $request, Product $product, Feedback $feedback): RedirectResponse
    {
        $this->authorizeOwnerFeedback($product, $feedback);
        $data = $request->validate([
            'status' => ['required', 'in:new,reviewed,planned,done'],
            'founder_note' => ['nullable', 'string', 'max:2000'],
        ]);
        $feedback->update($data);

        return back()->with('status', 'Workflow feedback diperbarui.');
    }

    public function export(): StreamedResponse
    {
        $productIds = Auth::user()->products()->pluck('id');
        $feedback = Feedback::query()->whereIn('product_id', $productIds)->with('product')->latest()->get();

        return response()->streamDownload(function () use ($feedback) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['product', 'name', 'email', 'rating', 'willingness', 'status', 'liked', 'confusing', 'needed_feature', 'founder_note', 'created_at']);
            foreach ($feedback as $item) {
                fputcsv($out, [
                    $item->product->name,
                    $item->name,
                    $item->email,
                    $item->rating,
                    $item->willingness,
                    $item->status,
                    Str::of($item->liked)->replace(["\r", "\n"], ' '),
                    Str::of($item->confusing)->replace(["\r", "\n"], ' '),
                    Str::of($item->needed_feature)->replace(["\r", "\n"], ' '),
                    Str::of($item->founder_note)->replace(["\r", "\n"], ' '),
                    $item->created_at,
                ]);
            }
            fclose($out);
        }, 'cloudtroops-feedback.csv', ['Content-Type' => 'text/csv']);
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        abort_unless($product->publication_status === 'published', 404);

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:160'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'liked' => ['nullable', 'string', 'max:2000'],
            'confusing' => ['nullable', 'string', 'max:2000'],
            'needed_feature' => ['nullable', 'string', 'max:2000'],
            'willingness' => ['required', 'in:yes,maybe,no'],
            'wants_updates' => ['nullable', 'boolean'],
        ]);

        $data['wants_updates'] = $request->boolean('wants_updates');
        $feedback = $product->feedback()->create($data);

        Mail::to($product->owner_email)->send(new FeedbackReceived($feedback->load('product')));

        return back()->with('status', 'Feedback tersimpan. Terima kasih sudah membantu founder.');
    }

    private function authorizeOwnerFeedback(Product $product, Feedback $feedback): void
    {
        abort_unless(Auth::check() && $product->user_id === Auth::id() && $feedback->product_id === $product->id, 403);
    }
}
