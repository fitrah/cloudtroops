<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'slug', 'tagline', 'description', 'category', 'stage', 'goal',
        'publication_status', 'published_at', 'moderation_note',
        'website_url', 'demo_url', 'support_url', 'logo_path', 'screenshot_paths', 'owner_name', 'owner_email', 'tags',
        'views_count', 'upvotes_count',
    ];

    protected $casts = [
        'tags' => 'array',
        'screenshot_paths' => 'array',
        'published_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function feedback(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }
}
