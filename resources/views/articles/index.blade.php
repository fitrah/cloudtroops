@php
    $jsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Artikel CloudTroops',
        'url' => route('articles.index'),
        'inLanguage' => 'id-ID',
        'description' => 'Kumpulan artikel belajar bareng, build in public, studi kasus, dan tips dari member CloudTroops.',
    ];
@endphp
<x-layouts.app
    title="Artikel — CloudTroops"
    description="Baca artikel belajar bareng, catatan build in public, studi kasus, dan tips dari member CloudTroops."
    :json-ld="$jsonLd"
>
<section class="section">
  <div class="section-head">
    <div>
      <p class="eyebrow">Belajar bareng</p>
      <h1>Artikel komunitas</h1>
      <p class="lead">Catatan, tutorial, studi kasus, dan cerita build in public dari member.</p>
    </div>
    <a class="btn primary" href="{{ route('articles.create') }}">Tulis Artikel</a>
  </div>

  <div class="toolbar">
    <form class="search" method="get">
      @if($sort !== 'latest')<input type="hidden" name="sort" value="{{ $sort }}">@endif
      @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
      <input name="q" value="{{ $q }}" placeholder="Cari artikel...">
      <button class="btn">Cari</button>
    </form>
    <div class="chip-row">
      <span class="toolbar-label">Urutkan</span>
      <a class="chip {{ $sort === 'latest' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => null, 'page' => null]) }}">Terbaru</a>
      <a class="chip {{ $sort === 'top' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'top', 'page' => null]) }}">Populer</a>
    </div>
  </div>

  <div class="tabs" aria-label="Kategori artikel">
    <a class="tab {{ $category === '' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}">Semua kategori</a>
    @foreach($categories as $slug => $label)
      <a class="tab {{ $category === $slug ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['category' => $slug, 'page' => null]) }}">{{ $label }}</a>
    @endforeach
  </div>

  <div class="grid">
    @forelse($articles as $article)
      <x-article-card :article="$article" />
    @empty
      <div class="empty">Belum ada artikel di kategori ini. Jadi penulis pertama!</div>
    @endforelse
  </div>
  {{ $articles->links() }}
</section>

<x-join-community />
</x-layouts.app>
