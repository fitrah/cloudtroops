@php
    $productJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'CollectionPage',
        'name' => 'Direktori Produk CloudTroops',
        'url' => route('products.index'),
        'inLanguage' => 'id-ID',
        'description' => 'Direktori produk lokal di CloudTroops: temukan produk baru, coba demo, beri feedback, dan dukung founders.',
    ];
@endphp
<x-layouts.app title="Direktori Produk — CloudTroops" description="Temukan produk lokal di CloudTroops: coba demo, beri feedback nyata, dan dukung founders." :json-ld="$productJsonLd">
<section class="section">
  <div class="section-head">
    <div>
      <p class="eyebrow">Showcase produk lokal</p>
      <h1>Direktori Produk</h1>
      <p class="lead">Temukan produk baru, coba demo, beri masukan, dan dukung founders lokal.</p>
    </div>
    <div class="actions">
      <a class="btn primary" href="{{ route('products.create') }}">Publish Produk</a>
      <a class="btn" href="{{ route('home') }}">Ke Feed Komunitas</a>
    </div>
  </div>
  <form class="filters" method="get">
    <label>Cari<input name="q" value="{{ request('q') }}" placeholder="Produk, kategori, masalah..."></label>
    <label>Stage<select name="stage"><option value="">Semua stage</option>@foreach($stageOptions as $value=>$label)<option value="{{ $value }}" @selected(request('stage') === $value)>{{ $label }}</option>@endforeach</select></label>
    <label>Tujuan<select name="goal"><option value="">Semua tujuan</option>@foreach($goalOptions as $value=>$label)<option value="{{ $value }}" @selected(request('goal') === $value)>{{ $label }}</option>@endforeach</select></label>
    <button class="btn">Filter</button><a class="btn" href="{{ route('products.index') }}">Reset</a>
  </form>
  <div class="grid">
  @forelse($products as $product)
    <x-product-card :product="$product" />
  @empty
    <div class="empty">Belum ada produk sesuai filter.</div>
  @endforelse
  </div>
  {{ $products->links() }}
</section>
</x-layouts.app>
