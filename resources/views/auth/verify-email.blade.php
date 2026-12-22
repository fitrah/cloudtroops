<x-layouts.app title="Verifikasi Email - CloudTroops" :noindex="true">
<section class="section narrow"><p class="eyebrow">Email verification</p><h1>Verifikasi email founder</h1><p class="lead">Kami sudah mengirim link verifikasi ke email akunmu. Klik link tersebut sebelum masuk dashboard.</p><form class="form" method="post" action="{{ route('verification.send') }}">@csrf<button class="btn primary">Kirim ulang link verifikasi</button><a class="btn" href="{{ route('home') }}">Kembali ke beranda</a></form></section>
</x-layouts.app>
