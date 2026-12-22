@props(['product'])
<article class="card product-card">
  @if($product->logo_path)<img class="thumb" src="{{ asset('storage/'.$product->logo_path) }}" alt="Logo {{ $product->name }}" loading="lazy">@endif
  <div class="meta">
    <span class="pill alt">Produk</span>
    <span>{{ ucfirst($product->stage) }}</span>
    <span>{{ $product->category }}</span>
    <span>{{ str_replace('_', ' ', ucfirst($product->goal)) }}</span>
  </div>
  <h3><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></h3>
  <p>{{ $product->tagline }}</p>
  <div class="tags">@foreach(($product->tags ?? []) as $tag)<span>#{{ $tag }}</span>@endforeach</div>
  <div class="card-foot">
    <span>👍 {{ $product->upvotes_count }}</span>
    <span>💬 {{ $product->feedback_count ?? 0 }}</span>
    <a href="{{ route('products.show', $product) }}">Lihat →</a>
  </div>
</article>
