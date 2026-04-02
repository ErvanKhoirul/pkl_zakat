<!DOCTYPE html>
<html lang="en">
<head>
  <title>Sistem Informasi Zakat - Yayasan Assalaam</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

  <link href="https://fonts.googleapis.com/css?family=Poppins:200,300,400,500,600,700,800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('user/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('user/css/style.css') }}">
</head>
<body>
  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand" href="{{ url('/') }}">Zakat Assalaam</a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="ftco-nav">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a href="{{ route('beranda') }}" class="nav-link">Home</a></li>
          <li class="nav-item"><a href="{{ route('about') }}" class="nav-link">Tentang</a></li>
          <li class="nav-item"><a href="{{ route('mustahik.index') }}" class="nav-link">Mustahik</a></li>
          <li class="nav-item"><a href="{{ route('wakaf.index') }}" class="nav-link">Wakaf</a></li>
           <li class="nav-item"><a href="{{ route('kontak.index') }}" class="nav-link">Kontak</a></li>
           <li class="nav-item"><a href="{{ route('donasi.index') }}" class="nav-link">Donasi</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Main Content -->
  <main>
    @yield('content')
  </main>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3 mt-5">
    <p class="mb-0">© {{ date('Y') }} Yayasan Assalaam Bandung. All Rights Reserved.</p>
  </footer>

 
</body>
</html>
