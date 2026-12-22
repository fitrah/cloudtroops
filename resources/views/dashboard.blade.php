<x-layouts.app title="Dashboard - CloudTroops" :noindex="true">
<section class="section">
  <div class="section-head"><div><p class="eyebrow">Dashboard member</p><h1>Produk Saya</h1><p class="lead">Pantau traction awal: views, upvote, feedback, dan masukan customer terbaru.</p></div><a class="btn primary" href="{{ route('products.create') }}">Tambah Produk</a></div>
  <div class="grid">@forelse($products as $product)<article class="card">@if($product->logo_path)<img class="thumb" src="{{ asset('storage/'.$product->logo_path) }}" alt="Logo {{ $product->name }}">@endif<div class="meta"><span>{{ ucfirst($product->stage) }}</span><span>{{ $product->category }}</span><span>{{ str_replace('_',' ',ucfirst($product->goal)) }}</span><span>{{ $product->publication_status }}</span></div><h3><a href="{{ route('products.show',$product) }}">{{ $product->name }}</a></h3><p>{{ $product->tagline }}</p><div class="card-foot"><span>👀 {{ $product->views_count }}</span><span>👍 {{ $product->upvotes_count }}</span><span>💬 {{ $product->feedback_count }}</span></div><div class="actions"><a class="btn" href="{{ route('products.edit',$product) }}">Edit</a><form method="post" action="{{ route('products.destroy',$product) }}" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button class="btn">Hapus</button></form></div>@if($product->feedback->count())<div class="feedback-list"><strong>Feedback terbaru</strong>@foreach($product->feedback->take(3) as $fb)<a href="{{ route('feedback.show',[$product,$fb]) }}">{{ $fb->name }} · {{ $fb->rating }}/5 · {{ Str::limit($fb->liked ?: $fb->needed_feature ?: 'Lihat detail', 50) }}</a>@endforeach</div>@endif</article>@empty<div class="empty">Belum ada produk. Publish produk pertama Bang.</div>@endforelse</div>
</section>

<section class="section">
  <div class="section-head"><div><p class="eyebrow">Konten komunitas</p><h2>Artikel Saya</h2><p class="lead">Tulis catatan belajar, tutorial, atau cerita build in public.</p></div><a class="btn primary" href="{{ route('articles.create') }}">Tulis Artikel</a></div>
  <div class="feedback-inbox">
    @forelse($articles as $article)
      <article class="feedback row">
        <div>
          <div class="meta">
            <span class="status-badge status-{{ $article->status }}">{{ $article->statusLabel() }}</span>
            <span>{{ $article->categoryLabel() }}</span>
            <span>{{ $article->views_count }} dibaca</span>
            <span>👏 {{ $article->likes_count }}</span>
            <span>💬 {{ $article->comments_count }}</span>
          </div>
          <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
          <p>{{ Str::limit($article->summary(120), 140) }}</p>
        </div>
        <div class="actions">
          <a class="btn" href="{{ route('articles.edit', $article) }}">Edit</a>
          <form method="post" action="{{ route('articles.destroy', $article) }}" onsubmit="return confirm('Hapus artikel ini?')">@csrf @method('DELETE')<button class="btn">Hapus</button></form>
        </div>
      </article>
    @empty
      <div class="empty">Belum ada artikel. Mulai tulis yang pertama.</div>
    @endforelse
  </div>
</section>

<section class="section">
  <div class="section-head"><div><p class="eyebrow">Feedback inbox</p><h2>Masukan customer</h2><p class="lead">Filter feedback per produk, minat pakai, dan rating agar founder cepat tahu prioritas follow-up.</p></div></div>
  <form class="filters" method="get">
    <label>Produk<select name="product_id"><option value="">Semua produk</option>@foreach($products as $product)<option value="{{ $product->id }}" @selected((string)request('product_id') === (string)$product->id)>{{ $product->name }}</option>@endforeach</select></label>
    <label>Minat pakai<select name="willingness"><option value="">Semua</option>@foreach(['yes'=>'Ya','maybe'=>'Mungkin','no'=>'Belum'] as $value=>$label)<option value="{{ $value }}" @selected(request('willingness') === $value)>{{ $label }}</option>@endforeach</select></label>
    <label>Rating<select name="rating"><option value="">Semua rating</option>@for($i=5;$i>=1;$i--)<option value="{{ $i }}" @selected((string)request('rating') === (string)$i)>{{ $i }}/5</option>@endfor</select></label>
    <button class="btn">Filter</button><a class="btn" href="{{ route('dashboard') }}">Reset</a><a class="btn" href="{{ route('feedback.export') }}">Export CSV</a>
  </form>
  <div class="feedback-inbox">
    @forelse($feedbackItems as $feedback)
      <article class="feedback row"><div><div class="meta"><span>{{ $feedback->product->name }}</span><span>{{ $feedback->rating }}/5</span><span>{{ $feedback->willingness }}</span>@if($feedback->wants_updates)<span>minta update</span>@endif</div><h3>{{ $feedback->name }}</h3><p>{{ Str::limit($feedback->liked ?: $feedback->confusing ?: $feedback->needed_feature ?: 'Tidak ada catatan teks.', 140) }}</p></div><a class="btn" href="{{ route('feedback.show',[$feedback->product,$feedback]) }}">Detail</a></article>
    @empty
      <div class="empty">Belum ada feedback sesuai filter.</div>
    @endforelse
  </div>
  {{ $feedbackItems->links() }}
</section>
</x-layouts.app>
