@php
    $productDescription = trim(strip_tags($product->tagline ?: $product->description));
    $productDescription = $productDescription !== ''
        ? \Illuminate\Support\Str::limit($productDescription, 200)
        : 'Kenali ' . $product->name . ' di CloudTroops: lihat detail produk, coba demo, beri feedback, dan ikuti update terbarunya.';
    $productImage = null;
    if (!empty($product->screenshot_paths[0])) {
        $productImage = asset('storage/' . $product->screenshot_paths[0]);
    } elseif ($product->logo_path) {
        $productImage = asset('storage/' . $product->logo_path);
    }
    $productJsonLd = [
        '@context' => 'https://schema.org',
        '@type' => 'SoftwareApplication',
        'name' => $product->name,
        'description' => $productDescription,
        'url' => route('products.show', $product),
        'applicationCategory' => $product->category ?: 'BusinessApplication',
        'operatingSystem' => 'Web',
        'inLanguage' => 'id-ID',
        'image' => $productImage ?: asset('images/og-default.jpg'),
        'publisher' => [
            '@type' => 'Organization',
            'name' => 'CloudTroops',
            'url' => url('/'),
        ],
    ];
    $feedbackItems = $product->feedback;
    $hasFeedback = $feedbackItems->isNotEmpty();
    $showFeedbackForm = !$hasFeedback || $errors->any();
@endphp
<x-layouts.app title="{{ $product->name }} - CloudTroops" :description="$productDescription" :image="$productImage" type="article" :json-ld="$productJsonLd">
<section class="detail">
    <div class="panel main-detail">
        @if($product->logo_path)<img class="product-logo" src="{{ asset('storage/'.$product->logo_path) }}" alt="Logo {{ $product->name }}">@endif
        <div class="meta">
            <span>{{ ucfirst($product->stage) }}</span>
            <span>{{ $product->category }}</span>
            <span>{{ str_replace('_',' ',ucfirst($product->goal)) }}</span>
        </div>
        <h1>{{ $product->name }}</h1>
        <p class="lead">{{ $product->tagline }}</p>
        <p class="description">{{ $product->description }}</p>
        <div class="tags">
            @foreach(($product->tags ?? []) as $tag)<span>#{{ $tag }}</span>@endforeach
        </div>
        @if($product->screenshot_paths)
        <div class="screenshots">
            @foreach($product->screenshot_paths as $path)<img src="{{ asset('storage/'.$path) }}" alt="Screenshot {{ $product->name }}">@endforeach
        </div>
        @endif
        <div class="actions">
            @if($product->demo_url)<a class="btn primary" target="_blank" href="{{ $product->demo_url }}">Coba Produk</a>@endif
            @if($product->website_url)<a class="btn" target="_blank" href="{{ $product->website_url }}">Website</a>@endif
            @if($product->support_url)<a class="btn support" target="_blank" href="{{ $product->support_url }}">❤️ Dukung Produk Ini</a>@endif
            <form method="post" action="{{ route('products.upvote',$product) }}">@csrf<button class="btn">👍 Upvote</button></form>
        </div>
    </div>
    <aside class="panel stats">
        <strong>{{ $product->upvotes_count }}</strong><span>upvote</span>
        <strong>{{ $product->views_count }}</strong><span>views</span>
        <strong>{{ $product->feedback()->count() }}</strong><span>feedback</span>
        <small>Owner: {{ $product->owner_name }}</small>
    </aside>
</section>
<section class="section split {{ $showFeedbackForm ? '' : 'is-collapsed' }}" id="feedback">
    <div class="feedback-column">
        <div class="split-head">
            <h2>Feedback customer</h2>
            @if($hasFeedback)
            <button type="button" class="btn primary feedback-toggle" data-feedback-toggle aria-expanded="{{ $showFeedbackForm ? 'true' : 'false' }}" aria-controls="feedback-form">{{ $showFeedbackForm ? 'Tutup form' : 'Beri feedback' }}</button>
            @endif
        </div>
        @forelse($feedbackItems as $fb)
        <article class="feedback">
            <strong>{{ $fb->name }} · {{ $fb->rating }}/5</strong>
            <p>{{ $fb->liked }}</p>
            @if($fb->needed_feature)<small>Butuh: {{ $fb->needed_feature }}</small>@endif
        </article>
        @empty
        <p>Belum ada feedback. Jadilah early customer pertama.</p>
        @endforelse
        @if($hasFeedback)
        <div class="feedback-foot">
            <button type="button" class="btn primary feedback-toggle" data-feedback-toggle aria-expanded="{{ $showFeedbackForm ? 'true' : 'false' }}" aria-controls="feedback-form">{{ $showFeedbackForm ? 'Tutup form' : 'Beri feedback' }}</button>
        </div>
        @endif
    </div>
    <div class="panel feedback-form" id="feedback-form" @if(!$showFeedbackForm) hidden @endif>
        <h2>Beri feedback</h2>
        @include('products.partials-errors')
        <form class="form" method="post" action="{{ route('feedback.store',$product) }}">
            @csrf
            <label>Nama<input name="name" value="{{ old('name') }}" required></label>
            <label>Email opsional<input name="email" type="email" value="{{ old('email') }}"></label>
            <label>Rating
                <select name="rating">
                    @foreach([5,4,3,2,1] as $rating)
                    <option value="{{ $rating }}" @selected((int) old('rating', 5) === $rating)>{{ $rating }}</option>
                    @endforeach
                </select>
            </label>
            <label>Apa yang disukai?<textarea name="liked" rows="3">{{ old('liked') }}</textarea></label>
            <label>Apa yang membingungkan?<textarea name="confusing" rows="3">{{ old('confusing') }}</textarea></label>
            <label>Fitur yang dibutuhkan?<textarea name="needed_feature" rows="3">{{ old('needed_feature') }}</textarea></label>
            <label>Mau pakai produk ini?
                <select name="willingness">
                    <option value="yes" @selected(old('willingness', 'maybe') === 'yes')>Ya</option>
                    <option value="maybe" @selected(old('willingness', 'maybe') === 'maybe')>Mungkin</option>
                    <option value="no" @selected(old('willingness', 'maybe') === 'no')>Belum</option>
                </select>
            </label>
            <label class="check"><input type="checkbox" name="wants_updates" value="1" @checked(old('wants_updates'))> Ikuti update produk</label>
            <button class="btn primary">Kirim Feedback</button>
        </form>
    </div>
</section>
</x-layouts.app>
