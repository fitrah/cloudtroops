<x-layouts.app title="Profil - CloudTroops">
<section class="section narrow"><p class="eyebrow">Account settings</p><h1>Profil founder</h1>@include('products.partials-errors')
<form class="form panel" method="post" action="{{ route('profile.update') }}">@csrf @method('PUT')<h2>Data akun</h2><label>Nama<input name="name" value="{{ old('name',$user->name) }}" required></label><label>Email<input type="email" name="email" value="{{ old('email',$user->email) }}" required></label><button class="btn primary">Simpan Profil</button></form>
<form class="form panel" method="post" action="{{ route('profile.password') }}">@csrf @method('PUT')<h2>Ganti password</h2><label>Password sekarang<input type="password" name="current_password" required></label><label>Password baru<input type="password" name="password" required></label><label>Konfirmasi password baru<input type="password" name="password_confirmation" required></label><button class="btn primary">Ganti Password</button></form>
</section>
</x-layouts.app>
