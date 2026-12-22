@php
    $isEdit = $article->exists;
    $action = $isEdit ? route('articles.update', $article) : route('articles.store');
    $tagValue = old('tags', $isEdit ? $article->tags->pluck('name')->implode(', ') : '');
@endphp
@include('products.partials-errors')
<form class="form" method="post" action="{{ $action }}" enctype="multipart/form-data" id="article-form"
      data-preview-url="{{ route('articles.preview') }}" data-image-url="{{ route('articles.image') }}">
  @csrf
  @if($isEdit) @method('PUT') @endif

  <label>Judul
    <input name="title" value="{{ old('title', $article->title) }}" required maxlength="200" placeholder="Judul yang jelas dan menarik">
  </label>

  <div class="two">
    <label>Kategori
      <select name="category" required>
        @foreach($categories as $slug => $label)
          <option value="{{ $slug }}" @selected(old('category', $article->category) === $slug)>{{ $label }}</option>
        @endforeach
      </select>
    </label>
    <label>Tag (pisahkan dengan koma)
      <input name="tags" value="{{ $tagValue }}" placeholder="laravel, produk, tips">
    </label>
  </div>

  <label>Ringkasan (opsional)
    <textarea name="excerpt" rows="2" maxlength="500" placeholder="Kosongkan untuk dibuat otomatis dari isi artikel">{{ old('excerpt', $article->excerpt) }}</textarea>
  </label>

  <label>Produk terkait (opsional)
    <select name="product_id">
      <option value="">Tidak ada</option>
      @foreach($products as $product)
        <option value="{{ $product->id }}" @selected((string) old('product_id', $article->product_id) === (string) $product->id)>{{ $product->name }}</option>
      @endforeach
    </select>
  </label>

  <label>Cover (opsional, maks 2MB)
    <input type="file" name="cover" accept="image/*">
  </label>
  @if($article->coverUrl())
    <label class="check"><input type="checkbox" name="remove_cover" value="1"> Hapus cover saat ini</label>
    <img class="cover-preview" src="{{ $article->coverUrl() }}" alt="Cover saat ini">
  @endif

  <div class="field">
    <div class="field-head">
      <span class="field-label">Isi artikel (Markdown)</span>
      <div class="editor-toolbar">
        <button type="button" class="btn" id="article-insert-image">📷 Sisipkan gambar</button>
        <button type="button" class="btn" id="article-preview-btn">👁 Pratinjau</button>
        <input type="file" id="article-image-input" accept="image/*" hidden>
      </div>
    </div>
    <textarea name="body" id="article-body" rows="18" required maxlength="60000" placeholder="Tulis di sini...&#10;&#10;## Subjudul&#10;&#10;Tulis paragraf, daftar, kutipan, atau blok kode.">{{ old('body', $article->body) }}</textarea>
    <small>Didukung Markdown: ## subjudul, **tebal**, *miring*, - daftar, &gt; kutipan, `kode`, dan blok kode dengan ```.</small>
  </div>

  <div class="panel preview-panel" id="article-preview-panel" hidden>
    <p class="eyebrow">Pratinjau</p>
    <div class="prose" id="article-preview-content"></div>
  </div>

  <label>Status
    <select name="status">
      <option value="draft" @selected(old('status', $article->status ?: 'draft') === 'draft')>Draft (hanya terlihat olehmu)</option>
      <option value="published" @selected(old('status', $article->status) === 'published')>Publikasikan</option>
    </select>
  </label>

  <div class="actions">
    <button class="btn primary">{{ $isEdit ? 'Simpan perubahan' : 'Simpan artikel' }}</button>
    <a class="btn" href="{{ $isEdit ? route('articles.show', $article) : route('articles.index') }}">Batal</a>
  </div>
</form>
