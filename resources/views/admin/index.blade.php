<x-layouts.app title="Admin - CloudTroops" :noindex="true">
<section class="section">
  <div class="section-head"><div><p class="eyebrow">Admin moderation</p><h1>Moderasi Produk</h1><p class="lead">Kelola status produk, alasan reject, founder, dan akun yang berisiko.</p></div><div class="panel stats"><strong>{{ $productsCount }}</strong><span>produk</span><strong>{{ $articlesCount }}</strong><span>artikel</span><strong>{{ $usersCount }}</strong><span>user</span><strong>{{ $pendingCount }}</strong><span>butuh review</span><strong>{{ $openReportsCount }}</strong><span>laporan terbuka</span></div></div>
  <form class="filters" method="get"><label>Cari<input name="q" value="{{ request('q') }}" placeholder="Produk, owner, email"></label><label>Status<select name="status"><option value="">Semua</option>@foreach(['draft','published','hidden','rejected'] as $status)<option value="{{ $status }}" @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></label><button class="btn">Filter</button><a class="btn" href="{{ route('admin.index') }}">Reset</a></form>
  <div class="feedback-inbox">
    @foreach($products as $product)
      <article class="feedback row"><div><div class="meta"><span>{{ $product->publication_status }}</span><span>{{ $product->category }}</span><span>{{ $product->feedback_count }} feedback</span><span>Founder: {{ $product->user?->name ?: $product->owner_name }}</span></div><h3>{{ $product->name }}</h3><p>{{ $product->tagline }}</p><small>{{ $product->owner_email }}</small>@if($product->moderation_note)<p><strong>Catatan admin:</strong> {{ $product->moderation_note }}</p>@endif</div><form class="form compact" method="post" action="{{ route('admin.products.update',$product) }}">@csrf @method('PUT')<select name="publication_status">@foreach(['draft','published','hidden','rejected'] as $status)<option value="{{ $status }}" @selected($product->publication_status===$status)>{{ ucfirst($status) }}</option>@endforeach</select><textarea name="moderation_note" rows="2" placeholder="Alasan reject / catatan moderasi untuk founder">{{ $product->moderation_note }}</textarea><button class="btn primary">Simpan</button></form></article>
    @endforeach
  </div>
  {{ $products->links() }}
</section>

<section class="section">
  <div class="section-head"><div><p class="eyebrow">Moderasi artikel</p><h2>Artikel komunitas</h2><p class="lead">Tinjau artikel member: sembunyikan, tolak dengan catatan, atau terbitkan kembali.</p></div></div>
  <form class="filters" method="get">
    <label>Cari<input name="article_q" value="{{ request('article_q') }}" placeholder="Judul, nama, username, email"></label>
    <label>Status<select name="article_status"><option value="">Semua</option>@foreach(\App\Models\Article::STATUSES as $status)<option value="{{ $status }}" @selected(request('article_status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
    <button class="btn">Filter</button><a class="btn" href="{{ route('admin.index') }}#artikel">Reset</a>
  </form>
  <div class="feedback-inbox" id="artikel">
    @forelse($articles as $article)
      <article class="feedback row">
        <div>
          <div class="meta">
            <span class="status-badge status-{{ $article->status }}">{{ $article->statusLabel() }}</span>
            <span>{{ $article->categoryLabel() }}</span>
            <span>{{ $article->views_count }} dibaca</span>
            <span>👏 {{ $article->likes_count }}</span>
            <span>💬 {{ $article->comments_count }}</span>
            <span>Penulis: {{ $article->user?->name ?? 'Member' }} ({{ $article->user?->username }})</span>
          </div>
          <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
          <p>{{ Str::limit($article->summary(140), 160) }}</p>
          @if($article->moderation_note)<p><strong>Catatan admin:</strong> {{ $article->moderation_note }}</p>@endif
        </div>
        <form class="form compact" method="post" action="{{ route('admin.articles.update', $article) }}">
          @csrf @method('PUT')
          <select name="status">@foreach(\App\Models\Article::STATUSES as $status)<option value="{{ $status }}" @selected($article->status===$status)>{{ ucfirst($status) }}</option>@endforeach</select>
          <textarea name="moderation_note" rows="2" placeholder="Catatan moderasi / alasan penolakan">{{ $article->moderation_note }}</textarea>
          <div class="actions"><button class="btn primary">Simpan</button><a class="btn" href="{{ route('articles.show', $article) }}">Lihat</a></div>
        </form>
      </article>
    @empty
      <div class="empty">Belum ada artikel.</div>
    @endforelse
  </div>
  {{ $articles->links() }}
</section>

<section class="section" id="laporan">
  <div class="section-head"><div><p class="eyebrow">Laporan konten</p><h2>Laporan member</h2><p class="lead">Tindak lanjuti laporan artikel dan komentar yang masuk.</p></div></div>
  <div class="feedback-inbox">
    @forelse($reports as $report)
      <article class="feedback row">
        <div>
          <div class="meta">
            <span>{{ $report->targetLabel() }}</span>
            <span>{{ $report->reasonLabel() }}</span>
            <span class="status-badge status-{{ $report->status }}">{{ $report->statusLabel() }}</span>
            <span>Pelapor: {{ $report->user?->name ?? 'Member' }}</span>
            <span>{{ $report->created_at?->diffForHumans() }}</span>
          </div>
          @if($report->targetUrl())
            <h3><a href="{{ $report->targetUrl() }}">{{ $report->targetLabel() }} #{{ $report->reportable_id }} →</a></h3>
          @else
            <h3>{{ $report->targetLabel() }} #{{ $report->reportable_id }} (sudah dihapus)</h3>
          @endif
          @if($report->reportable_type === \App\Models\ArticleComment::class && $report->reportable)
            <p>“{{ Str::limit($report->reportable->body, 180) }}”</p>
            @if($report->reportable->status === 'published')
              <form method="post" action="{{ route('admin.comments.update', $report->reportable) }}">
                @csrf @method('PUT')
                <input type="hidden" name="status" value="hidden">
                <button class="btn">Sembunyikan komentar</button>
              </form>
            @else
              <small>Komentar sudah disembunyikan.</small>
            @endif
          @elseif($report->reportable_type === \App\Models\Article::class && $report->reportable)
            <p>{{ Str::limit($report->reportable->title, 160) }}</p>
          @endif
          @if($report->details)<p><strong>Detail:</strong> {{ $report->details }}</p>@endif
        </div>
        <form class="form compact" method="post" action="{{ route('admin.reports.update', $report) }}">
          @csrf @method('PUT')
          <select name="status">@foreach(['open','resolved','dismissed'] as $status)<option value="{{ $status }}" @selected($report->status===$status)>{{ ucfirst($status) }}</option>@endforeach</select>
          <button class="btn primary">Simpan</button>
        </form>
      </article>
    @empty
      <div class="empty">Belum ada laporan.</div>
    @endforelse
  </div>
  {{ $reports->links() }}
</section>

<section class="section"><div class="section-head"><div><p class="eyebrow">Founder/User management</p><h2>User & founder</h2><p class="lead">Lihat jumlah produk, beri admin flag, atau suspend akun spam.</p></div></div><div class="feedback-inbox">@foreach($users as $user)<article class="feedback row"><div><div class="meta"><span>{{ $user->products_count }} produk</span>@if($user->is_admin)<span>admin</span>@endif @if($user->is_suspended)<span>suspended</span>@endif</div><h3><a href="{{ $user->username ? route('authors.show', $user->username) : '#' }}">{{ $user->name }}</a></h3><p>{{ $user->email }} · {{ '@'.$user->username }}</p>@if($user->suspension_note)<small>{{ $user->suspension_note }}</small>@endif</div><form class="form compact" method="post" action="{{ route('admin.users.update',$user) }}">@csrf @method('PUT')<label class="check"><input type="checkbox" name="is_admin" value="1" @checked($user->is_admin)> Admin</label><label class="check"><input type="checkbox" name="is_suspended" value="1" @checked($user->is_suspended)> Suspend</label><textarea name="suspension_note" rows="2" placeholder="Catatan suspend">{{ $user->suspension_note }}</textarea><button class="btn">Update user</button></form></article>@endforeach</div>{{ $users->links() }}</section>
</x-layouts.app>
