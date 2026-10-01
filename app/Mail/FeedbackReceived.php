<?php

namespace App\Mail;

use App\Models\Feedback;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FeedbackReceived extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Feedback $feedback) {}

    public function build(): self
    {
        $product = $this->feedback->product;
        return $this->subject('Feedback baru untuk '.$product->name)
            ->view('emails.feedback-received', ['feedback' => $this->feedback, 'product' => $product]);
    }
}
