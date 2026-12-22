<x-layouts.app title="Edit {{ $product->name }} - CloudTroops" :noindex="true">
<section class="section narrow"><p class="eyebrow">Founder dashboard</p><h1>Edit produk</h1><p class="lead">Perbarui profil produk, link demo, dukungan, logo, dan screenshot.</p>
@include('products.partials-errors')
<form class="form" method="post" enctype="multipart/form-data" action="{{ route('products.update', $product) }}">
@include('products._form', ['product' => $product, 'method' => 'PUT', 'button' => 'Simpan Perubahan'])
</form></section>
</x-layouts.app>
