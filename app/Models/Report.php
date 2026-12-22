<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Report extends Model
{
    public const REASONS = [
        'spam' => 'Spam',
        'menyinggung' => 'Menyinggung / tidak pantas',
        'di-luar-topik' => 'Di luar topik',
        'hak-cipta' => 'Pelanggaran hak cipta',
        'lainnya' => 'Lainnya',
    ];

    public const STATUSES = ['open', 'resolved', 'dismissed'];

    protected $fillable = ['user_id', 'reportable_type', 'reportable_id', 'reason', 'details', 'status'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    public function reasonLabel(): string
    {
        return self::REASONS[$this->reason] ?? ucfirst((string) $this->reason);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'open' => 'Terbuka',
            'resolved' => 'Selesai',
            'dismissed' => 'Diabaikan',
            default => ucfirst((string) $this->status),
        };
    }

    public function targetLabel(): string
    {
        return match ($this->reportable_type) {
            Article::class => 'Artikel',
            ArticleComment::class => 'Komentar',
            Product::class => 'Produk',
            default => class_basename((string) $this->reportable_type),
        };
    }

    public function targetUrl(): ?string
    {
        $target = $this->reportable;
        if ($target instanceof Article) {
            return route('articles.show', $target);
        }
        if ($target instanceof ArticleComment && $target->article) {
            return route('articles.show', $target->article).'#komentar-'.$target->id;
        }
        if ($target instanceof Product) {
            return route('products.show', $target);
        }

        return null;
    }
}
