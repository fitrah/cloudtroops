<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{ $title ?? 'CloudTroops' }}</title>
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
  <nav class="nav"><a class="brand" href="{{ route('home') }}">☁️ CloudTroops</a><div class="nav-links">@auth<a href="{{ route('dashboard') }}" class="btn">Dashboard</a><a href="{{ route('profile.edit') }}" class="btn">Profil</a>@if(auth()->user()->is_admin)<a href="{{ route('admin.index') }}" class="btn">Admin</a>@endif<form method="post" action="{{ route('logout') }}" style="display:inline">@csrf<button class="btn">Logout</button></form>@else<a href="{{ route('login') }}" class="btn">Login</a><a href="{{ route('register') }}" class="btn">Daftar</a>@endauth<a href="{{ route('products.create') }}" class="btn primary">Publish Produk</a></div></nav>
  @if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
  <main>{{ $slot }}</main>
  <footer class="footer">CloudTroops MVP — tempat founder bertemu early customer, feedback, dan dukungan.<br><a href="{{ route('pages.terms') }}">Terms</a> · <a href="{{ route('pages.privacy') }}">Privacy</a> · <a href="{{ route('pages.disclaimer') }}">Disclaimer</a> · <a href="{{ route('pages.contact') }}">Contact</a></footer>
</body>
</html>
