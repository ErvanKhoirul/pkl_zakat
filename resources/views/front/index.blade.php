@extends('layouts.user')

@section('content')

<!-- =======================
     HERO SECTION
=========================== -->
<div class="hero-wrap d-flex align-items-center justify-content-center" 
     style="background-image: linear-gradient(rgba(0,0,0,0.50), rgba(0,0,0,0.50)), 
            url('{{ asset('user/images/zakat.jpg') }}'); 
            height: 450px; 
            background-size: cover; 
            background-position: center;">

  <div class="text-center text-white">
    <h1 class="fw-bold display-4  text-white" style="letter-spacing:1px;">Sistem Informasi ZISWAF</h1>
    <p class="mt-3 fs-5">Transparansi & kemudahan dalam pengelolaan Zakat, Infaq, Sedekah & Wakaf</p>
  </div>
</div>

<!-- =======================
     PROGRAM SECTION
=========================== -->
<section class="py-5">
  <div class="container">

    <div class="text-center mb-5">
      <span class="text-primary fw-semibold">Program</span>
      <h2 class="fw-bold">Program Penyaluran Zakat</h2>
      <p class="text-muted">Pilihan program terbaik untuk penyaluran dana ZIS</p>
    </div>

    <div class="row">
      @forelse($programs as $program)
      <div class="col-md-4 mb-4">

        <div class="card h-100 border-0 shadow-lg program-card">
          <div class="position-relative">

            <img src="{{ $program->foto ? asset('storage/foto_program/'.$program->foto) : asset('user/images/renov1.jpg') }}"
                 class="card-img-top"
                 alt="{{ $program->nama_program }}"
                 style="height:260px; object-fit:cover; border-radius:12px 12px 0 0;">

            @if($program->status == 'aktif')
              <span class="badge bg-success position-absolute top-0 end-0 m-3 shadow">Aktif</span>
            @else
              <span class="badge bg-secondary position-absolute top-0 end-0 m-3 shadow">Tidak Aktif</span>
            @endif

          </div>

          <div class="card-body d-flex flex-column" style="border-radius: 0 0 12px 12px;">
            <h5 class="fw-bold text-primary">{{ ucfirst($program->nama_program) }}</h5>
            <p class="card-text text-muted">{{ Str::limit($program->deskripsi, 100, '...') }}</p>

            <div class="mt-auto">
              <p class="fw-semibold mb-2">
                Dana terkumpul:  
                <span class="text-success">Rp {{ number_format($program->dana_terkumpul, 0, ',', '.') }}</span>
              </p>
              <a href="{{ route('program.show', $program->id) }}" 
                 class="btn btn-outline-primary w-100 fw-semibold">
                 Lihat Detail
              </a>
            </div>
          </div>
        </div>

      </div>
      @empty
      <div class="col-12 text-center">
        <p class="text-muted">Belum ada program tersedia.</p>
      </div>
      @endforelse
    </div>

  </div>
</section>

<!-- =======================
     BERITA SECTION
=========================== -->
<!-- =======================
     BERITA SECTION
=========================== -->
<section class="py-5 bg-light">
  <div class="container">

    <div class="text-center mb-5">
      <span class="text-primary fw-semibold">Berita</span>
      <h2 class="fw-bold">Berita & Artikel Terbaru</h2>
      <p class="text-muted">Informasi kegiatan & penyaluran terbaru yayasan</p>
    </div>

    <div class="row">
      @forelse($beritas as $item)
      <div class="col-md-4 mb-4">

        <div class="card h-100 border-0 shadow-lg berita-card">
          
          {{-- Thumbnail (Video / Gambar) --}}
          <div class="position-relative">
            @if($item->video)
              <video 
                class="w-100 rounded-top"
                style="height:230px; object-fit:cover;"
                muted 
                autoplay 
                loop 
                playsinline>
                <source src="{{ asset('storage/video_berita/'.$item->video) }}" type="video/mp4">
              </video>
            @else
              <img src="{{ $item->gambar 
                          ? asset('storage/foto_berita/'.$item->gambar) 
                          : asset('user/images/banjir02.jpg') }}"
                   class="w-100 rounded-top"
                   alt="{{ $item->judul }}"
                   style="height:230px; object-fit:cover;">
            @endif
          </div>

          <div class="card-body d-flex flex-column">

            {{-- Judul --}}
            <h5 class="fw-bold">{{ $item->judul }}</h5>

            {{-- Meta Info --}}
            <small class="text-muted mb-2">
              ✍ {{ $item->penulis ?? 'Admin' }} |
              {{ $item->tanggal 
                    ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y')
                    : '-' }}
            </small>

            {{-- Ringkasan --}}
            <p class="text-muted">
              {{ Str::limit(strip_tags($item->isi), 100, '...') }}
            </p>

            {{-- Tombol --}}
            <a href="{{ route('berita.show', $item->id) }}" 
               class="btn btn-primary mt-auto w-100 fw-semibold">
              Baca Selengkapnya
            </a>

          </div>
        </div>

      </div>
      @empty
      <div class="col-12 text-center">
        <p class="text-muted">Belum ada berita.</p>
      </div>
      @endforelse
    </div>

  </div>
</section>


<!-- =======================
     CUSTOM CSS
=========================== -->
<style>
  .program-card, .berita-card {
    border-radius: 12px;
    transition: all .3s ease;
  }

  .program-card:hover, .berita-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
  }

  .subheading {
    font-size: 14px;
    letter-spacing: 1px;
    font-weight: 600;
    text-transform: uppercase;
    color: #0d6efd;
  }
</style>

@endsection
