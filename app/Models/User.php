<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

#[Fillable([
    'name', 'username', 'email', 'password', 'bio', 'avatar_path',
    'is_admin', 'is_suspended', 'suspension_note',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /** Username yang tidak boleh dipakai member. */
    public const RESERVED_USERNAMES = [
        'admin', 'administrator', 'artikel', 'produk', 'dashboard', 'login', 'logout',
        'daftar', 'register', 'profil', 'profile', 'pengaturan', 'settings', 'u', 'api',
        'storage', 'images', 'build', 'laporan', 'report', 'onboarding', 'terms',
        'privacy', 'disclaimer', 'contact', 'kontak', 'kategori', 'tags', 'tag',
        'cari', 'search', 'buat', 'tulis', 'edit', 'home', 'cloudtroops', 'support',
        'bantuan', 'about', 'tentang', 'masuk', 'akun',
    ];

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function articleComments(): HasMany
    {
        return $this->hasMany(ArticleComment::class);
    }

    public static function generateUsername(string $name, ?string $email = null): string
    {
        $base = Str::limit(Str::slug($name), 26, '');
        if (strlen(trim($base, '-')) < 3 && $email) {
            $base = Str::limit(Str::slug((string) Str::before($email, '@')), 26, '');
        }
        if (strlen(trim($base, '-')) < 3) {
            $base = 'member';
        }
        $base = trim($base, '-');
        if (in_array($base, self::RESERVED_USERNAMES, true)) {
            $base .= '-member';
        }

        $candidate = $base;
        $i = 2;
        while (in_array($candidate, self::RESERVED_USERNAMES, true) || static::where('username', $candidate)->exists()) {
            $candidate = $base.'-'.$i++;
        }

        return $candidate;
    }

    public function avatarUrl(): ?string
    {
        return $this->avatar_path ? asset('storage/'.$this->avatar_path) : null;
    }

    public function initials(): string
    {
        $words = preg_split('/\s+/u', trim((string) $this->name)) ?: [];
        $letters = collect($words)->filter()->take(2)->map(fn ($word) => mb_strtoupper(mb_substr($word, 0, 1)))->implode('');

        return $letters !== '' ? $letters : 'M';
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_suspended' => 'boolean',
        ];
    }
}
