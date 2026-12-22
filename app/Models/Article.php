<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Article extends Model
{
    public const CATEGORIES = [
        'belajar-bareng' => 'Belajar Bareng',
        'build-in-public' => 'Build in Public',
        'studi-kasus' => 'Studi Kasus',
        'tips-tools' => 'Tips & Tools',
        'diskusi' => 'Diskusi',
    ];

    public const STATUSES = ['draft', 'published', 'hidden', 'rejected'];

    protected $fillable = [
        'user_id', 'product_id', 'title', 'slug', 'excerpt', 'body', 'cover_path',
        'category', 'status', 'published_at', 'views_count', 'likes_count',
        'bookmarks_count', 'comments_count', 'moderation_note',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'views_count' => 'integer',
        'likes_count' => 'integer',
        'bookmarks_count' => 'integer',
        'comments_count' => 'integer',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class);
    }

    public function likes(): HasMany
    {
        return $this->hasMany(ArticleLike::class);
    }

    public function bookmarks(): HasMany
    {
        return $this->hasMany(ArticleBookmark::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(ArticleComment::class);
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function scopePopular(Builder $query): Builder
    {
        return $query->where('published_at', '>=', now()->subDays(30))
            ->orderByRaw('(likes_count + bookmarks_count + (comments_count * 2)) desc')
            ->orderByDesc('published_at');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published' && $this->published_at !== null && $this->published_at->isPast();
    }

    public function categoryLabel(): string
    {
        return self::CATEGORIES[$this->category] ?? Str::headline((string) $this->category);
    }

    public function plainText(): string
    {
        $html = Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);

        return trim(preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5)));
    }

    public function summary(int $limit = 180): string
    {
        return filled($this->excerpt) ? $this->excerpt : Str::limit($this->plainText(), $limit);
    }

    public function readingMinutes(): int
    {
        $words = preg_match_all('/[\p{L}\p{N}]+/u', $this->plainText());
        return max(1, (int) ceil(((int) $words) / 200));
    }

    public function coverUrl(): ?string
    {
        return $this->cover_path ? asset('storage/'.$this->cover_path) : null;
    }

    public function renderedBody(): string
    {
        return Str::markdown((string) $this->body, [
            'html_input' => 'strip',
            'allow_unsafe_links' => false,
        ]);
    }

    public function score(): int
    {
        return $this->likes_count + $this->bookmarks_count + ($this->comments_count * 2);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'published' => 'Terbit',
            'draft' => 'Draft',
            'hidden' => 'Disembunyikan',
            'rejected' => 'Ditolak',
            default => ucfirst((string) $this->status),
        };
    }
}
