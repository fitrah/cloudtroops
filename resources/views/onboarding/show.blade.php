<x-layouts.app title="Onboarding Founder - CloudTroops" :noindex="true">
<section class="section narrow"><p class="eyebrow">Founder onboarding</p><h1>Lengkapi produk pertama</h1><p class="lead">CloudTroops bekerja paling baik kalau founder langsung punya profil produk lengkap: problem, demo, logo/screenshot, dan link support bila ada.</p>
<div class="grid">
  <article class="card"><div class="meta"><span>{{ $hasCompletedProfile ? 'Selesai' : 'Perlu dilengkapi' }}</span></div><h3>1. Akun founder</h3><p>Pastikan nama dan email founder benar agar feedback dan reset password terkirim.</p><a class="btn" href="{{ route('profile.edit') }}">Cek profil</a></article>
  <article class="card"><div class="meta"><span>{{ $hasProduct ? 'Selesai' : 'Belum ada produk' }}</span></div><h3>2. Publish produk</h3><p>Tambahkan nama, tagline, stage, tujuan, link demo, logo, screenshot, dan support link.</p><a class="btn primary" href="{{ route('products.create') }}">Buat produk pertama</a></article>
  <article class="card"><div class="meta"><span>Berikutnya</span></div><h3>3. Kumpulkan feedback</h3><p>Bagikan halaman produk, pantau feedback inbox, lalu tandai workflow new/reviewed/planned/done.</p><a class="btn" href="{{ route('dashboard') }}">Buka dashboard</a></article>
</div>
@if($products->count())<section class="panel main-detail"><h2>Produk terbaru</h2>@foreach($products as $product)<p><strong>{{ $product->name }}</strong> · {{ $product->publication_status }} · <a href="{{ route('products.show',$product) }}">lihat</a></p>@endforeach</section>@endif
</section>
</x-layouts.app>
