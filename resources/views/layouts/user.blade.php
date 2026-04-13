<!DOCTYPE html>
<html lang="id">
<head>
  <title>Sistem Informasi Zakat - Yayasan Assalaam</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600&family=Lora:wght@500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('user/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">
  @stack('styles')

  <style>
    *, *::before, *::after { box-sizing: border-box; }
    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      color: #1a1a1a;
      background: #fff;
    }

    /* ── Navbar ── */
    .main-nav {
      background: rgba(10, 26, 20, 0.97);
      backdrop-filter: blur(10px);
      border-bottom: 1px solid rgba(255,255,255,0.06);
      padding: 0.75rem 0;
      position: sticky;
      top: 0;
      z-index: 1000;
    }
    .nav-brand {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }
    .nav-brand-icon {
      width: 36px; height: 36px;
      background: linear-gradient(135deg, #1D9E75, #0F6E56);
      border-radius: 9px;
      display: flex; align-items: center; justify-content: center;
      font-size: 18px;
      flex-shrink: 0;
    }
    .nav-brand-text {
      display: flex; flex-direction: column; line-height: 1.15;
    }
    .nav-brand-text strong {
      font-size: 0.95rem;
      font-weight: 600;
      color: #fff;
      letter-spacing: 0.2px;
    }
    .nav-brand-text span {
      font-size: 0.68rem;
      color: rgba(255,255,255,0.45);
      font-weight: 400;
      letter-spacing: 0.3px;
    }
    .nav-links { display: flex; align-items: center; gap: 0.25rem; }
    .nav-links a {
      color: rgba(255,255,255,0.65);
      text-decoration: none;
      font-size: 0.875rem;
      font-weight: 500;
      padding: 0.45rem 0.9rem;
      border-radius: 8px;
      transition: color 0.15s, background 0.15s;
      white-space: nowrap;
    }
    .nav-links a:hover { color: #fff; background: rgba(255,255,255,0.07); }
    .nav-links a.active {
      color: #fff;
      background: rgba(29,158,117,0.22);
    }
    .nav-links a.active::after {
      content: '';
      display: block;
      height: 2px;
      background: #1D9E75;
      border-radius: 2px;
      margin-top: 2px;
    }
    .navbar-toggler {
      border: 1px solid rgba(255,255,255,0.2);
      border-radius: 8px;
      padding: 6px 10px;
    }
    .navbar-toggler-icon {
      background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255,255,255,0.8%29' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e");
    }
    @media (max-width: 991px) {
      .nav-links {
        flex-direction: column;
        align-items: flex-start;
        padding: 1rem 0 0.5rem;
        gap: 0.1rem;
      }
      .nav-links a { width: 100%; }
    }

    /* ── Footer ── */
    .main-footer {
      background: #0a1a14;
      border-top: 1px solid rgba(255,255,255,0.06);
      padding: 3rem 0 2rem;
      margin-top: 5rem;
    }
    .footer-brand {
      font-family: 'Lora', serif;
      font-size: 1.15rem;
      font-weight: 600;
      color: #fff;
      margin-bottom: 0.35rem;
    }
    .footer-tagline {
      font-size: 0.82rem;
      color: rgba(255,255,255,0.4);
      margin-bottom: 1.5rem;
    }
    .footer-links {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 0.25rem 1.5rem;
      margin-bottom: 1.75rem;
    }
    .footer-links a {
      font-size: 0.825rem;
      color: rgba(255,255,255,0.5);
      text-decoration: none;
      transition: color 0.15s;
    }
    .footer-links a:hover { color: #5DCAA5; }
    .footer-divider {
      height: 1px;
      background: rgba(255,255,255,0.07);
      margin: 0 auto 1.5rem;
      max-width: 480px;
    }
    .footer-copy {
      font-size: 0.78rem;
      color: rgba(255,255,255,0.28);
    }
    .footer-green { color: #1D9E75; }
  </style>
</head>
<body>

{{-- ══════════════════════════════
     NAVBAR
══════════════════════════════ --}}
<nav class="main-nav">
  <div class="container d-flex align-items-center justify-content-between">

    <a href="{{ url('/') }}" class="nav-brand">
      <div class="nav-brand-icon">🕌</div>
      <div class="nav-brand-text">
        <strong>Zakat Assalaam</strong>
        <span>Yayasan Assalaam Bandung</span>
      </div>
    </a>

    <button class="navbar-toggler d-lg-none" type="button"
            data-bs-toggle="collapse" data-bs-target="#ftco-nav"
            aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse d-lg-flex justify-content-end" id="ftco-nav">
      <div class="nav-links">
        <a href="{{ route('beranda') }}"       class="{{ request()->routeIs('beranda')     ? 'active' : '' }}">Home</a>
        <a href="{{ route('about') }}"         class="{{ request()->routeIs('about')       ? 'active' : '' }}">Tentang</a>
        <a href="{{ route('mustahik.index') }}" class="{{ request()->routeIs('mustahik.*') ? 'active' : '' }}">Mustahik</a>
        <a href="{{ route('wakaf.index') }}"   class="{{ request()->routeIs('wakaf.*')     ? 'active' : '' }}">Wakaf</a>
        <a href="{{ route('kontak.index') }}"  class="{{ request()->routeIs('kontak.*')    ? 'active' : '' }}">Kontak</a>
      </div>
    </div>

  </div>
</nav>

{{-- ══════════════════════════════
     MAIN CONTENT
══════════════════════════════ --}}
<main>
  @yield('content')
</main>

{{-- ══════════════════════════════
     FOOTER
══════════════════════════════ --}}
<footer class="main-footer text-center">
  <div class="container">
    <p class="footer-brand">Yayasan Assalaam Bandung</p>
    <p class="footer-tagline">Transparansi dalam pengelolaan Zakat, Infaq, Sedekah &amp; Wakaf</p>

    <div class="footer-links">
      <a href="{{ route('beranda') }}">Home</a>
      <a href="{{ route('about') }}">Tentang</a>
      <a href="{{ route('mustahik.index') }}">Mustahik</a>
      <a href="{{ route('wakaf.index') }}">Wakaf</a>
      <a href="{{ route('kontak.index') }}">Kontak</a>
    </div>

    <div class="footer-divider"></div>

    <p class="footer-copy">
      © {{ date('Y') }} <span class="footer-green">Yayasan Assalaam</span>. All Rights Reserved.
    </p>
  </div>
</footer>


<script src="{{ asset('user/js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')

</body>
</html>