@props([
    'title' => 'CloudTroops',
    'description' => 'CloudTroops adalah komunitas belajar dan berbagi untuk founder, builder, dan early adopter: baca artikel, ikut diskusi, dan temukan produk lokal untuk dicoba.',
    'image' => null,
    'type' => 'website',
    'canonical' => null,
    'noindex' => false,
    'jsonLd' => null,
])
@php
    $siteName = 'CloudTroops';
    $pageTitle = trim((string) $title) !== '' ? trim((string) $title) : $siteName;
    $metaDescription = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', (string) $description)), 200);
    $canonicalUrl = $canonical ?: url()->current();
    $usingDefaultImage = blank($image);
    $ogImage = $usingDefaultImage ? asset('images/og-default.jpg') : $image;
    $jsonFlags = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT;
@endphp
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{ $pageTitle }}</title>
  <meta name="description" content="{{ $metaDescription }}">
  @if($noindex)
  <meta name="robots" content="noindex, nofollow">
  @else
  <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1">
  @endif
  <link rel="canonical" href="{{ $canonicalUrl }}">
  <meta name="theme-color" content="#2563eb">
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">
  <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('images/icon-512.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">

  <meta property="og:site_name" content="{{ $siteName }}">
  <meta property="og:locale" content="id_ID">
  <meta property="og:type" content="{{ $type }}">
  <meta property="og:title" content="{{ $pageTitle }}">
  <meta property="og:description" content="{{ $metaDescription }}">
  <meta property="og:url" content="{{ $canonicalUrl }}">
  <meta property="og:image" content="{{ $ogImage }}">
  <meta property="og:image:secure_url" content="{{ $ogImage }}">
  @if($usingDefaultImage)
  <meta property="og:image:type" content="image/jpeg">
  <meta property="og:image:width" content="1200">
  <meta property="og:image:height" content="630">
  @endif
  <meta property="og:image:alt" content="{{ $pageTitle }}">

  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="{{ $pageTitle }}">
  <meta name="twitter:description" content="{{ $metaDescription }}">
  <meta name="twitter:image" content="{{ $ogImage }}">
  <meta name="twitter:image:alt" content="{{ $pageTitle }}">

  @if($jsonLd)
  <script type="application/ld+json">{!! json_encode($jsonLd, $jsonFlags) !!}</script>
  @endif
  @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
  <nav class="nav">
    <a class="brand" href="{{ route('home') }}">☁️ CloudTroops</a>
    <div class="nav-links">
      <a href="{{ route('articles.index') }}" class="nav-link">Artikel</a>
      <a href="{{ route('products.index') }}" class="nav-link">Produk</a>
      @auth
        <a href="{{ route('dashboard') }}" class="btn">Dashboard</a>
        <a href="{{ route('profile.edit') }}" class="btn">Profil</a>
        @if(auth()->user()->is_admin)<a href="{{ route('admin.index') }}" class="btn">Admin</a>@endif
        <form method="post" action="{{ route('logout') }}" style="display:inline">@csrf<button class="btn">Logout</button></form>
      @else
        <a href="{{ route('login') }}" class="btn">Login</a>
        <a href="{{ route('register') }}" class="btn">Daftar</a>
      @endauth
      <a href="{{ route('articles.create') }}" class="btn primary">Tulis Artikel</a>
    </div>
  </nav>
  @if(session('status'))<div class="flash">{{ session('status') }}</div>@endif
  <main>{{ $slot }}</main>
  <footer class="footer">CloudTroops — komunitas belajar bareng, berbagi catatan, dan tumbuh bareng.<br><a href="{{ route('pages.terms') }}">Terms</a> · <a href="{{ route('pages.privacy') }}">Privacy</a> · <a href="{{ route('pages.disclaimer') }}">Disclaimer</a> · <a href="{{ route('pages.contact') }}">Contact</a><br><span class="footer-community"><a href="{{ config('community.telegram') }}" target="_blank" rel="noopener noreferrer">Gabung Telegram</a> · <a href="{{ config('community.whatsapp') }}" target="_blank" rel="noopener noreferrer">Gabung Grup WhatsApp</a></span></footer>
</body>
</html>
