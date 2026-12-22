@props(['article'])
<article class="card article-card">
  <a class="article-cover" href="{{ route('articles.show', $article) }}" aria-label="Baca {{ $article->title }}">
    @if($article->coverUrl())
      <img src="{{ $article->coverUrl() }}" alt="Cover {{ $article->title }}" loading="lazy">
    @else
      <span class="cover-placeholder">
        <span class="pill">{{ $article->categoryLabel() }}</span>
        <span class="cover-mark">☁️</span>
      </span>
    @endif
  </a>
  <div class="meta">
    <span class="pill">{{ $article->categoryLabel() }}</span>
    <span>{{ $article->readingMinutes() }} menit baca</span>
  </div>
  <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
  <p>{{ $article->summary(140) }}</p>
  <div class="card-foot">
    <span class="author-inline">
      <span class="avatar sm">{{ $article->user?->initials() ?? 'M' }}</span>
      {{ $article->user?->name ?? 'Member' }}
    </span>
    <span class="card-stats">👏 {{ $article->likes_count }} · 💬 {{ $article->comments_count }} · 👀 {{ $article->views_count }}</span>
  </div>
</article>
