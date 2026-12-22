@php
    $articleDescription = \Illuminate\Support\Str::limit($article->summary(180), 200);
    $articlePlain = $article->plainText();
    $showLead = filled($article->excerpt) && ! \Illuminate\Support\Str::startsWith($articlePlain, rtrim((string) $article->excerpt, '.'));
    $articleImage = $article->coverUrl() ?: asset('images/og-default.jpg');
    $articleJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => \Illuminate\Support\Str::limit($article->title, 110),
        'description' => $articleDescription,
        'image' => [$articleImage],
        'datePublished' => optional($article->published_at)->toIso8601String(),
        'dateModified' => optional($article->updated_at)->toIso8601String(),
        'inLanguage' => 'id-ID',
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => route('articles.show', $article)],
        'author' => array_filter([
            '@type' => 'Person',
            'name' => $article->user?->name ?? 'Member',
            'url' => $article->user?->username ? route('authors.show', $article->user->username) : null,
        ]),
        'publisher' => ['@type' => 'Organization', 'name' => 'CloudTroops', 'url' => url('/')],
    ];
@endphp
<x-layouts.app
    :title="$article->title.' - CloudTroops'"
    :description="$articleDescription"
    :image="$articleImage"
    type="article"
    :json-ld="$articleJsonLd"
>
@if(! $article->isPublished())
  <div class="flash">Pratinjau: artikel ini berstatus {{ strtolower($article->statusLabel()) }} dan belum tampil di publik.</div>
@endif

<section class="article-layout">
  <div class="panel article-main">
    <div class="meta">
      <span class="pill">{{ $article->categoryLabel() }}</span>
      <span>{{ $article->readingMinutes() }} menit baca</span>
      @if($article->published_at)<span>{{ $article->published_at->format('d M Y') }}</span>@endif
    </div>
    <h1>{{ $article->title }}</h1>
    @if($showLead)
      <p class="lead">{{ $article->excerpt }}</p>
    @endif
    <div class="author-line">
      <span class="avatar">{{ $article->user?->initials() ?? 'M' }}</span>
      <div>
        <strong>
          @if($article->user?->username)<a href="{{ route('authors.show', $article->user->username) }}">{{ $article->user->name }}</a>@else{{ $article->user?->name ?? 'Member' }}@endif
        </strong>
        <small>
          @if($article->user?->username){{ '@'.$article->user->username }} · @endif
          {{ $article->published_at ? $article->published_at->diffForHumans() : 'belum terbit' }}
        </small>
      </div>
      @if($canEdit)<a class="btn" href="{{ route('articles.edit', $article) }}">Edit</a>@endif
    </div>

    @if($article->coverUrl())
      <img class="article-hero" src="{{ $article->coverUrl() }}" alt="Cover {{ $article->title }}">
    @endif

    <div class="prose">{!! $article->renderedBody() !!}</div>

    @if($article->tags->isNotEmpty())
      <div class="tags">
        @foreach($article->tags as $tag)<span>#{{ $tag->name }}</span>@endforeach
      </div>
    @endif

    @if($article->product)
      <a class="linked-product" href="{{ route('products.show', $article->product) }}">
        <div>
          <small>Produk terkait</small>
          <strong>{{ $article->product->name }}</strong>
          <p>{{ $article->product->tagline }}</p>
        </div>
        <span>Lihat →</span>
      </a>
    @endif

    <div class="article-actions">
      @auth
        <form method="post" action="{{ route('articles.like', $article) }}">
          @csrf
          <button class="btn {{ $liked ? 'is-active' : '' }}">👏 {{ $liked ? 'Sudah suka' : 'Suka' }} · {{ $article->likes_count }}</button>
        </form>
        <form method="post" action="{{ route('articles.bookmark', $article) }}">
          @csrf
          <button class="btn {{ $bookmarked ? 'is-active' : '' }}">🔖 {{ $bookmarked ? 'Tersimpan' : 'Simpan' }} · {{ $article->bookmarks_count }}</button>
        </form>
      @else
        <a class="btn" href="{{ route('login') }}">👏 Suka · {{ $article->likes_count }}</a>
        <a class="btn" href="{{ route('login') }}">🔖 Simpan · {{ $article->bookmarks_count }}</a>
      @endauth
      <button type="button" class="btn" data-share-url="{{ route('articles.show', $article) }}">🔗 Bagikan</button>
      <span class="meta"><span>👀 {{ $article->views_count }} dibaca</span></span>
    </div>

    @auth
      <details class="report-box">
        <summary>Laporkan artikel ini</summary>
        <form class="form" method="post" action="{{ route('reports.store') }}">
          @csrf
          <input type="hidden" name="type" value="article">
          <input type="hidden" name="id" value="{{ $article->id }}">
          <label>Alasan
            <select name="reason">
              @foreach(\App\Models\Report::REASONS as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
            </select>
          </label>
          <label>Detail opsional<textarea name="details" rows="2" maxlength="1000" placeholder="Jelaskan singkat masalahnya"></textarea></label>
          <button class="btn">Kirim laporan</button>
        </form>
      </details>
    @endauth
  </div>

  <aside class="article-side">
    <div class="panel author-card">
      <span class="avatar lg">{{ $article->user?->initials() ?? 'M' }}</span>
      <div>
        <strong>{{ $article->user?->name ?? 'Member' }}</strong>
        @if($article->user?->username)<small>{{ '@'.$article->user->username }}</small>@endif
      </div>
      @if($article->user?->bio)<p>{{ \Illuminate\Support\Str::limit($article->user->bio, 160) }}</p>@endif
      @if($article->user?->username)
        <a class="btn" href="{{ route('authors.show', $article->user->username) }}">Lihat profil</a>
      @endif
    </div>

    @if($related->isNotEmpty())
      <div class="panel">
        <h3>Artikel terkait</h3>
        <div class="related-list">
          @foreach($related as $item)
            <a href="{{ route('articles.show', $item) }}">
              <strong>{{ \Illuminate\Support\Str::limit($item->title, 70) }}</strong>
              <small>{{ $item->readingMinutes() }} menit · 👏 {{ $item->likes_count }}</small>
            </a>
          @endforeach
        </div>
      </div>
    @endif

    <div class="panel cta-panel">
      <strong>Punya catatan belajar?</strong>
      <p>Bagikan ke komunitas dan bantu member lain belajar bareng.</p>
      <a class="btn primary" href="{{ route('articles.create') }}">Tulis Artikel</a>
    </div>
  </aside>
</section>

<section class="section narrow" id="komentar">
  <div class="panel">
    <div class="split-head"><h2>Komentar ({{ $comments->count() }})</h2></div>

    @auth
      @if(auth()->user()->is_suspended)
        <p class="muted">Akun kamu sedang disuspend, jadi belum bisa berkomentar.</p>
      @elseif(! auth()->user()->hasVerifiedEmail())
        <p class="muted">Verifikasi email dulu untuk ikut berkomentar. <a href="{{ route('verification.notice') }}">Verifikasi →</a></p>
      @else
        <form class="form" method="post" action="{{ route('articles.comments.store', $article) }}">
          @csrf
          <label>Tanggapan
            <textarea name="body" rows="4" maxlength="3000" placeholder="Tulis komentar yang membangun..." required>{{ old('body') }}</textarea>
          </label>
          <button class="btn primary">Kirim komentar</button>
        </form>
      @endif
    @else
      <p class="muted"><a href="{{ route('login') }}">Masuk</a> atau <a href="{{ route('register') }}">daftar</a> untuk ikut berdiskusi.</p>
    @endauth

    <div class="comment-list">
      @forelse($comments as $comment)
        <article class="comment" id="komentar-{{ $comment->id }}">
          <div class="comment-head">
            <span class="avatar sm">{{ $comment->user?->initials() ?? 'M' }}</span>
            <div>
              <strong>{{ $comment->user?->name ?? 'Member' }}</strong>
              <small>{{ $comment->created_at->diffForHumans() }}</small>
            </div>
            @auth
              <div class="comment-tools">
                @if(auth()->id() === $comment->user_id || auth()->user()->is_admin)
                  <form method="post" action="{{ route('comments.destroy', $comment) }}" onsubmit="return confirm('Hapus komentar ini?')">
                    @csrf @method('DELETE')
                    <button class="link-btn">Hapus</button>
                  </form>
                @endif
                @if(auth()->id() !== $comment->user_id)
                  <details class="report-inline">
                    <summary>Laporkan</summary>
                    <form class="form" method="post" action="{{ route('reports.store') }}">
                      @csrf
                      <input type="hidden" name="type" value="comment">
                      <input type="hidden" name="id" value="{{ $comment->id }}">
                      <select name="reason" aria-label="Alasan laporan">
                        @foreach(\App\Models\Report::REASONS as $value => $label)<option value="{{ $value }}">{{ $label }}</option>@endforeach
                      </select>
                      <button class="btn">Kirim</button>
                    </form>
                  </details>
                @endif
              </div>
            @endauth
          </div>
          <p>{!! nl2br(e($comment->body)) !!}</p>
        </article>
      @empty
        <p class="muted">Belum ada komentar. Jadi yang pertama berbagi tanggapan.</p>
      @endforelse
    </div>
  </div>
</section>

<x-join-community />
</x-layouts.app>
