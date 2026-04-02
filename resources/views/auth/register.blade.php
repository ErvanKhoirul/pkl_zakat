<!DOCTYPE html>
<html
  lang="en"
  class="light-style customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free"
>
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />

  <title>Register | Zakat Assalaam</title>

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans&display=swap" rel="stylesheet" />

  <!-- Icons -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/demo.css') }}" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />

  <script src="{{ asset('assets/vendor/js/helpers.js') }}"></script>
  <script src="{{ asset('assets/js/config.js') }}"></script>
</head>

<body>

<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
      <div class="card">
        <div class="card-body">

          {{-- LOGO --}}
          <div class="app-brand justify-content-center mb-4">
            <a href="{{ url('/') }}" class="app-brand-link d-flex align-items-center gap-2">
              <span class="app-brand-logo">
                <img src="{{ asset('assets/img/logoassalaam.png') }}" style="max-height:80px;">
              </span>
              <span class="app-brand-text fw-bold text-primary fs-3">
                zakatAssalaam
              </span>
            </a>
          </div>

          <h4 class="mb-2">Buat akun baru 👋</h4>
          <p class="mb-4">Daftar untuk mulai berdonasi</p>

          {{-- FORM REGISTER --}}
          <form method="POST" action="{{ route('register') }}">
            @csrf

            <div class="mb-3">
              <label class="form-label">Nama</label>
              <input type="text" name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}" required>
              @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}" required>
              @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
              @enderror
            </div>

   <div class="mb-3 form-password-toggle">
  <label class="form-label" for="password">Password</label>
  <div class="input-group input-group-merge">
    <input
      type="password"
      id="password"
      class="form-control"
      name="password"
      placeholder="············"
      aria-describedby="password"
      required
    />
    <span class="input-group-text cursor-pointer">
      <i class="bx bx-hide"></i>
    </span>
  </div>
</div>




     <div class="mb-3 form-password-toggle">
  <label class="form-label" for="password_confirmation">Konfirmasi Password</label>
  <div class="input-group input-group-merge">
    <input
      type="password"
      id="password_confirmation"
      class="form-control"
      name="password_confirmation"
      placeholder="············"
      required
    />
    <span class="input-group-text cursor-pointer">
      <i class="bx bx-hide"></i>
    </span>
  </div>
</div>


            <button class="btn btn-primary d-grid w-100">
              Register
            </button>
          </form>

          <p class="text-center mt-3">
            <span>Sudah punya akun?</span>
            <a href="{{ route('login') }}">Login</a>
          </p>

        </div>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="{{ asset('assets/vendor/libs/jquery/jquery.js') }}"></script>
<script src="{{ asset('assets/vendor/js/bootstrap.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
