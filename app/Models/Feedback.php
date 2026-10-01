<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedback';

    protected $fillable = [
        'product_id', 'name', 'email', 'rating', 'liked', 'confusing',
        'needed_feature', 'willingness', 'status', 'founder_note', 'wants_updates',
    ];

    protected $casts = [
        'wants_updates' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
