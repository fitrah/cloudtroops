<x-layouts.app title="Edit Artikel - CloudTroops" :noindex="true">
<section class="section narrow">
  <p class="eyebrow">Edit artikel</p>
  <h1>{{ $article->title }}</h1>
  @if(in_array($article->status, ['hidden', 'rejected'], true))
    <div class="errors">
      Artikel ini berstatus <strong>{{ strtolower($article->statusLabel()) }}</strong>.
      @if($article->moderation_note) Catatan admin: {{ $article->moderation_note }} @endif
      Simpan sebagai draft untuk revisi, atau pilih Publikasikan untuk mengajukan ulang.
    </div>
  @endif
  <div class="panel">
    @include('articles._form')
  </div>
</section>
</x-layouts.app>
