<x-layouts.app title="Publish Produk - CloudTroops" :noindex="true">
<section class="section narrow"><p class="eyebrow">Founder onboarding</p><h1>Publish produk</h1><p class="lead">Masukkan detail aplikasi agar customer bisa mencoba, memberi feedback, follow update, dan mendukung lewat link eksternal.</p>
@include('products.partials-errors')
<form class="form" method="post" enctype="multipart/form-data" action="{{ route('products.store') }}">
@include('products._form', ['product' => $product, 'button' => 'Publish Produk'])
</form></section>
</x-layouts.app>
