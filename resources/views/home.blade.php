@php
    $homeJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'WebSite',
        'name' => 'CloudTroops',
        'alternateName' => 'CloudTroops.id',
        'url' => url('/'),
        'inLanguage' => 'id-ID',
        'description' => 'Komunitas belajar bareng, berbagi artikel, dan showcase produk lokal untuk founder, builder, dan early adopter di Indonesia.',
    ];
@endphp
<x-layouts.app
    title="CloudTroops — Komunitas Belajar Bareng & Bangun Produk"
    description="Baca artikel dan catatan belajar dari member, ikut diskusi, lalu temukan produk lokal untuk dicoba dan diberi feedback nyata."
    :json-ld="$homeJsonLd"
>
<section class="hero">
  <div>
    <p class="eyebrow">Komunitas belajar &amp; bangun produk</p>
    <h1>Belajar bareng, bangun bareng, dapetin feedback nyata.</h1>
    <p class="lead">Baca catatan dan studi kasus dari member, ikut diskusi, lalu tunjukkan produkmu untuk dicoba dan diberi masukan oleh early adopter.</p>
    <div class="actions">
      <a class="btn primary" href="{{ route('articles.create') }}">Tulis Artikel</a>
      <a class="btn" href="#feed">Jelajahi Feed</a>
      <a class="btn" href="{{ route('products.create') }}">Publish Produk</a>
    </div>
  </div>
  <div class="panel stats">
    <strong>{{ $stats['articles'] }}</strong><span>artikel dipublikasikan</span>
    <strong>{{ $stats['products'] }}</strong><span>produk dipublikasikan</span>
    <strong>{{ $stats['members'] }}</strong><span>member terdaftar</span>
  </div>
</section>

<section class="section" id="feed">
  <div class="section-head">
    <div>
      <p class="eyebrow">Latest &amp; Top</p>
      <h2>Feed komunitas</h2>
      <p class="lead">Artikel dan produk terbaru atau paling populer dalam satu tempat.</p>
    </div>
    <form class="search" method="get">
      @if($type !== 'all')<input type="hidden" name="type" value="{{ $type }}">@endif
      @if($sort !== 'latest')<input type="hidden" name="sort" value="{{ $sort }}">@endif
      @if($category)<input type="hidden" name="category" value="{{ $category }}">@endif
      @if(request('stage'))<input type="hidden" name="stage" value="{{ request('stage') }}">@endif
      @if(request('goal'))<input type="hidden" name="goal" value="{{ request('goal') }}">@endif
      <input name="q" value="{{ $q }}" placeholder="Cari artikel atau produk...">
      <button class="btn">Cari</button>
    </form>
  </div>

  <div class="toolbar">
    <div class="chip-row" role="tablist" aria-label="Filter tipe konten">
      <a class="chip {{ $type === 'all' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['type' => null, 'page' => null]) }}">Semua</a>
      <a class="chip {{ $type === 'artikel' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['type' => 'artikel', 'page' => null]) }}">Artikel</a>
      <a class="chip {{ $type === 'produk' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['type' => 'produk', 'category' => null, 'page' => null]) }}">Produk</a>
    </div>
    <div class="chip-row">
      <span class="toolbar-label">Urutkan</span>
      <a class="chip {{ $sort === 'latest' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => null, 'page' => null]) }}">Terbaru</a>
      <a class="chip {{ $sort === 'top' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['sort' => 'top', 'page' => null]) }}">Populer</a>
    </div>
  </div>

  @if($type !== 'produk')
  <div class="tabs" aria-label="Kategori artikel">
    <a class="tab {{ $category === '' ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['category' => null, 'page' => null]) }}">Semua kategori</a>
    @foreach($categories as $slug => $label)
      <a class="tab {{ $category === $slug ? 'active' : '' }}" href="{{ request()->fullUrlWithQuery(['category' => $slug, 'page' => null]) }}">{{ $label }}</a>
    @endforeach
  </div>
  @endif

  @if($type === 'all')
    <div class="grid">
      @forelse($items as $item)
        @if($item['type'] === 'article')
          <x-article-card :article="$item['model']" />
        @else
          <x-product-card :product="$item['model']" />
        @endif
      @empty
        <div class="empty">Belum ada konten sesuai filter. Mulai dengan menulis artikel pertama.</div>
      @endforelse
    </div>
    <div class="section-foot">
      <a class="btn" href="{{ route('articles.index') }}">Semua artikel →</a>
      <a class="btn" href="{{ route('products.index') }}">Semua produk →</a>
    </div>
  @elseif($type === 'artikel')
    <div class="grid">
      @forelse($articles as $article)
        <x-article-card :article="$article" />
      @empty
        <div class="empty">Belum ada artikel sesuai filter.</div>
      @endforelse
    </div>
    {{ $articles->links() }}
  @else
    <form class="filters" method="get">
      <input type="hidden" name="type" value="produk">
      @if($sort !== 'latest')<input type="hidden" name="sort" value="{{ $sort }}">@endif
      <label>Cari<input name="q" value="{{ $q }}" placeholder="Produk, kategori, masalah..."></label>
      <label>Stage<select name="stage"><option value="">Semua stage</option>@foreach($stageOptions as $value => $label)<option value="{{ $value }}" @selected(request('stage') === $value)>{{ $label }}</option>@endforeach</select></label>
      <label>Tujuan<select name="goal"><option value="">Semua tujuan</option>@foreach($goalOptions as $value => $label)<option value="{{ $value }}" @selected(request('goal') === $value)>{{ $label }}</option>@endforeach</select></label>
      <button class="btn">Filter</button><a class="btn" href="{{ route('home', ['type' => 'produk']) }}#feed">Reset</a>
    </form>
    <div class="grid">
      @forelse($products as $product)
        <x-product-card :product="$product" />
      @empty
        <div class="empty">Belum ada produk sesuai filter.</div>
      @endforelse
    </div>
    {{ $products->links() }}
  @endif
</section>

<x-join-community />
</x-layouts.app>
