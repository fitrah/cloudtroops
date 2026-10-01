<x-layouts.app title="CloudTroops">
<section class="hero">
  <div>
    <p class="eyebrow">Product discovery untuk aplikasi lokal</p>
    <h1>Temukan customer pertama, kumpulkan feedback nyata, dan bangun traction.</h1>
    <p class="lead">CloudTroops menghubungkan pemilik aplikasi dengan early adopter. Fokus fase awal: coba produk, beri masukan, follow update, dan dukung via link donasi eksternal.</p>
    <div class="actions"><a class="btn primary" href="{{ route('products.create') }}">Publish Produk</a><a class="btn" href="#products">Jelajahi Produk</a></div>
  </div>
  <div class="panel stats"><strong>{{ $products->total() }}</strong><span>produk dipublikasikan</span><strong>{{ $featured->sum('upvotes_count') }}</strong><span>dukungan komunitas</span></div>
</section>

<section class="section" id="products">
  <div class="section-head"><div><p class="eyebrow">Discover → Try → Feedback → Support</p><h2>Produk terbaru</h2></div></div>
  <form class="filters" method="get">
    <label>Cari<input name="q" value="{{ request('q') }}" placeholder="Produk, kategori, masalah..."></label>
    <label>Stage<select name="stage"><option value="">Semua stage</option>@foreach($stageOptions as $value=>$label)<option value="{{ $value }}" @selected(request('stage') === $value)>{{ $label }}</option>@endforeach</select></label>
    <label>Tujuan<select name="goal"><option value="">Semua tujuan</option>@foreach($goalOptions as $value=>$label)<option value="{{ $value }}" @selected(request('goal') === $value)>{{ $label }}</option>@endforeach</select></label>
    <button class="btn">Filter</button><a class="btn" href="{{ route('home') }}#products">Reset</a>
  </form>
  <div class="grid">
  @forelse($products as $product)
    <article class="card">
      @if($product->logo_path)<img class="thumb" src="{{ asset('storage/'.$product->logo_path) }}" alt="Logo {{ $product->name }}">@endif
      <div class="meta"><span>{{ ucfirst($product->stage) }}</span><span>{{ $product->category }}</span><span>{{ str_replace('_',' ',ucfirst($product->goal)) }}</span></div>
      <h3><a href="{{ route('products.show',$product) }}">{{ $product->name }}</a></h3>
      <p>{{ $product->tagline }}</p>
      <div class="tags">@foreach(($product->tags ?? []) as $tag)<span>#{{ $tag }}</span>@endforeach</div>
      <div class="card-foot"><span>👍 {{ $product->upvotes_count }}</span><span>💬 {{ $product->feedback_count }}</span><a href="{{ route('products.show',$product) }}">Lihat →</a></div>
    </article>
  @empty
    <div class="empty">Belum ada produk sesuai filter.</div>
  @endforelse
  </div>
  {{ $products->links() }}
</section>
</x-layouts.app>
