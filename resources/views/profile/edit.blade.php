<x-layouts.app title="Profil - CloudTroops" :noindex="true">
<section class="section narrow"><p class="eyebrow">Account settings</p><h1>Profil member</h1>@include('products.partials-errors')
<form class="form panel" method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">@csrf @method('PUT')
  <h2>Data akun &amp; profil publik</h2>
  <label>Nama<input name="name" value="{{ old('name',$user->name) }}" required></label>
  <label>Username<input name="username" value="{{ old('username',$user->username) }}" required maxlength="30" pattern="[a-z0-9](?:[a-z0-9-]{1,28}[a-z0-9])" placeholder="nama-kamu"></label>
  @if($user->username)
    <small>Profil publik: <a href="{{ route('authors.show',$user->username) }}">{{ route('authors.show',$user->username) }}</a></small>
  @endif
  <label>Email<input type="email" name="email" value="{{ old('email',$user->email) }}" required></label>
  <label>Bio<textarea name="bio" rows="4" maxlength="1000" placeholder="Ceritakan singkat siapa kamu dan apa yang sedang kamu bangun">{{ old('bio',$user->bio) }}</textarea></label>
  <label>Foto profil (opsional, maks 2MB)<input type="file" name="avatar" accept="image/*"></label>
  @if($user->avatarUrl())
    <img class="avatar lg" src="{{ $user->avatarUrl() }}" alt="Avatar {{ $user->name }}">
  @endif
  <button class="btn primary">Simpan Profil</button>
</form>
<form class="form panel" method="post" action="{{ route('profile.password') }}">@csrf @method('PUT')<h2>Ganti password</h2><label>Password sekarang<input type="password" name="current_password" required></label><label>Password baru<input type="password" name="password" required></label><label>Konfirmasi password baru<input type="password" name="password_confirmation" required></label><button class="btn primary">Ganti Password</button></form>
</section>
</x-layouts.app>
