@php
    $profileDescription = $author->bio
        ? \Illuminate\Support\Str::limit($author->bio, 180)
        : 'Profil '.$author->name.' di CloudTroops: artikel, produk, dan kontribusi komunitas.';
    $profileJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfilePage',
        'mainEntity' => array_filter([
            '@type' => 'Person',
            'name' => $author->name,
            'alternateName' => $author->username,
            'description' => $author->bio,
            'url' => route('authors.show', $author->username),
        ]),
    ];
@endphp
<x-layouts.app
    :title="$author->name.' (@'.$author->username.') - CloudTroops'"
    :description="$profileDescription"
    :image="$author->avatarUrl()"
    :canonical="route('authors.show', $author->username)"
    :json-ld="$profileJsonLd"
>
<section class="section narrow">
  <div class="panel profile-head">
    @if($author->avatarUrl())
      <img class="avatar lg" src="{{ $author->avatarUrl() }}" alt="Avatar {{ $author->name }}">
    @else
      <span class="avatar lg">{{ $author->initials() }}</span>
    @endif
    <div class="profile-info">
      <p class="eyebrow">Member sejak {{ $author->created_at?->format('M Y') }}</p>
      <h1>{{ $author->name }}</h1>
      <p class="muted">{{ '@'.$author->username }}</p>
      @if($author->bio)<p class="lead">{{ $author->bio }}</p>@endif
      <div class="meta">
        <span>{{ $stats['articles'] }} artikel</span>
        <span>{{ $stats['products'] }} produk</span>
        <span>👏 {{ $stats['likes'] }} suka</span>
      </div>
      @auth
        @if(auth()->id() === $author->id)
          <div class="actions"><a class="btn" href="{{ route('profile.edit') }}">Edit profil</a></div>
        @endif
      @endauth
    </div>
  </div>
</section>

<section class="section narrow">
  <div class="section-head">
    <div><p class="eyebrow">Tulisan</p><h2>Artikel</h2></div>
  </div>
  <div class="grid">
    @forelse($articles as $article)
      <x-article-card :article="$article" />
    @empty
      <div class="empty">Belum ada artikel dari member ini.</div>
    @endforelse
  </div>
  {{ $articles->links() }}
</section>

@if($products->isNotEmpty())
<section class="section narrow">
  <div class="section-head">
    <div><p class="eyebrow">Produk</p><h2>Produk yang dibangun</h2></div>
  </div>
  <div class="grid">
    @foreach($products as $product)
      <x-product-card :product="$product" />
    @endforeach
  </div>
</section>
@endif
</x-layouts.app>
