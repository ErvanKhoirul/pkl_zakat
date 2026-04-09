@extends('layouts.user')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  body { font-family: 'Plus Jakarta Sans', sans-serif; }

  /* ── Hero ── */
  .hero-section {
    position: relative;
    height: 520px;
    background-size: cover;
    background-position: center;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .hero-overlay {
    position: absolute; inset: 0;
    background: linear-gradient(135deg, rgba(10,40,30,0.72) 0%, rgba(10,40,30,0.45) 100%);
  }
  .hero-content {
    position: relative;
    text-align: center;
    color: #fff;
    max-width: 680px;
    padding: 0 1.5rem;
  }
  .hero-content h1 {
    font-family: 'Lora', serif;
    font-size: clamp(2rem, 5vw, 3rem);
    font-weight: 600;
    line-height: 1.2;
    margin-bottom: 1rem;
  }
  .hero-content p {
    font-size: 1.05rem;
    opacity: 0.88;
    margin-bottom: 2rem;
  }
  .hero-badge {
    display: inline-flex;
    gap: 1.5rem;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.2);
    border-radius: 50px;
    padding: 0.55rem 1.5rem;
    font-size: 0.85rem;
    backdrop-filter: blur(6px);
  }
  .hero-badge span { opacity: 0.9; }
  .hero-badge strong { opacity: 1; }

  /* ── Section headers ── */
  .section-label {
    font-size: 0.78rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #1D9E75;
    display: block;
    margin-bottom: 0.4rem;
  }
  .section-title {
    font-family: 'Lora', serif;
    font-size: 1.75rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.5rem;
  }
  .section-sub {
    font-size: 0.93rem;
    color: #6b7280;
    margin: 0;
  }

  /* ── Program cards ── */
  .program-card {
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    overflow: hidden;
    background: #fff;
    transition: transform 0.25s ease, border-color 0.25s ease;
    height: 100%;
  }
  .program-card:hover {
    transform: translateY(-6px);
    border-color: #5DCAA5;
  }
  .program-card img {
    height: 220px;
    width: 100%;
    object-fit: cover;
    display: block;
  }
  .program-card .card-body {
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
  }
  .program-card .card-title {
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.5rem;
  }
  .program-card .card-text {
    font-size: 0.875rem;
    color: #6b7280;
    flex-grow: 1;
    margin-bottom: 1rem;
  }
  .dana-label { font-size: 0.78rem; color: #9ca3af; margin-bottom: 2px; }
  .dana-value { font-size: 1rem; font-weight: 600; color: #1D9E75; margin-bottom: 1rem; }
  .badge-status {
    position: absolute; top: 12px; right: 12px;
    font-size: 0.72rem; font-weight: 500;
    padding: 4px 10px; border-radius: 20px;
  }
  .badge-aktif { background: #E1F5EE; color: #0F6E56; }
  .badge-nonaktif { background: #f3f4f6; color: #6b7280; }

  .btn-detail {
    display: block; width: 100%;
    padding: 0.55rem;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    text-align: center;
    text-decoration: none;
    background: transparent;
    transition: all 0.15s;
  }
  .btn-detail:hover {
    background: #f0fdf9;
    border-color: #1D9E75;
    color: #1D9E75;
  }

  /* ── Berita cards ── */
  .berita-section { background: #f9fafb; }

  .berita-card {
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    overflow: hidden;
    background: #fff;
    transition: transform 0.25s ease, border-color 0.25s ease;
    height: 100%;
  }
  .berita-card:hover {
    transform: translateY(-6px);
    border-color: #5DCAA5;
  }
  .berita-card .media-wrap {
    height: 210px;
    overflow: hidden;
  }
  .berita-card .media-wrap img,
  .berita-card .media-wrap video {
    width: 100%; height: 100%;
    object-fit: cover;
    display: block;
  }
  .berita-card .card-body {
    padding: 1.25rem;
    display: flex;
    flex-direction: column;
  }
  .berita-card .card-title {
    font-size: 0.98rem;
    font-weight: 600;
    color: #111827;
    margin-bottom: 0.35rem;
    line-height: 1.4;
  }
  .berita-meta {
    font-size: 0.78rem;
    color: #9ca3af;
    margin-bottom: 0.6rem;
  }
  .berita-card .card-text {
    font-size: 0.855rem;
    color: #6b7280;
    flex-grow: 1;
    margin-bottom: 1rem;
  }
  .btn-baca {
    display: block;
    width: 100%;
    padding: 0.55rem;
    background: #1D9E75;
    color: #fff;
    border-radius: 10px;
    text-align: center;
    text-decoration: none;
    font-size: 0.875rem;
    font-weight: 500;
    transition: background 0.15s;
  }
  .btn-baca:hover { background: #0F6E56; color: #fff; }

  /* ── Empty state ── */
  .empty-state {
    padding: 3rem 0;
    color: #9ca3af;
    font-size: 0.925rem;
    text-align: center;
  }
</style>
@endpush

@section('content')

{{-- ═══════════════════════════════
     HERO
════════════════════════════════ --}}
<div class="hero-section"
     style="background-image: url('{{ asset('user/images/zakat.jpg') }}');">
  <div class="hero-overlay"></div>
  <div class="hero-content">
    <h1>Sistem Informasi ZISWAF Yayasan Assalaam</h1>
    <p>Transparansi &amp; kemudahan dalam pengelolaan Zakat, Infaq, Sedekah &amp; Wakaf</p>
    <div class="hero-badge">
      <span>🕌 <strong>Zakat</strong></span>
      <span>🤲 <strong>Infaq</strong></span>
      <span>💚 <strong>Sedekah</strong></span>
      <span>🏡 <strong>Wakaf</strong></span>
    </div>
  </div>
</div>

{{-- ═══════════════════════════════
     PROGRAM
════════════════════════════════ --}}
<section class="py-5">
  <div class="container">

    <div class="text-center mb-5">
      <span class="section-label">Program</span>
      <h2 class="section-title">Program Penyaluran Zakat</h2>
      <p class="section-sub">Pilihan program terbaik untuk penyaluran dana ZIS</p>
    </div>

    <div class="row g-3">
      @forelse($programs as $program)
      <div class="col-md-4">
        <div class="program-card">
          <div class="position-relative">
            <img src="{{ $program->foto
                          ? asset('storage/foto_program/'.$program->foto)
                          : asset('user/images/renov1.jpg') }}"
                 alt="{{ $program->nama_program }}">
            @if($program->status == 'aktif')
              <span class="badge-status badge-aktif">Aktif</span>
            @else
              <span class="badge-status badge-nonaktif">Tidak Aktif</span>
            @endif
          </div>
          <div class="card-body">
            <p class="card-title">{{ ucfirst($program->nama_program) }}</p>
            <p class="card-text">{{ Str::limit($program->deskripsi, 100, '...') }}</p>
            <p class="dana-label">Dana terkumpul</p>
            <p class="dana-value">Rp {{ number_format($program->dana_terkumpul, 0, ',', '.') }}</p>
            <a href="{{ route('program.show', $program->id) }}" class="btn-detail">Lihat Detail</a>
          </div>
        </div>
      </div>
      @empty
      <div class="col-12 empty-state">Belum ada program tersedia.</div>
      @endforelse
    </div>

  </div>
</section>

{{-- ═══════════════════════════════
     BERITA
════════════════════════════════ --}}
<section class="py-5 berita-section">
  <div class="container">

    <div class="text-center mb-5">
      <span class="section-label">Berita</span>
      <h2 class="section-title">Berita &amp; Artikel Terbaru</h2>
      <p class="section-sub">Informasi kegiatan &amp; penyaluran terbaru yayasan</p>
    </div>

    <div class="row g-3">
      @forelse($beritas as $item)
      <div class="col-md-4">
        <div class="berita-card">
          <div class="media-wrap">
            @if($item->video)
              <video muted autoplay loop playsinline>
                <source src="{{ asset('storage/video_berita/'.$item->video) }}" type="video/mp4">
              </video>
            @else
              <img src="{{ $item->gambar
                            ? asset('storage/foto_berita/'.$item->gambar)
                            : asset('user/images/banjir02.jpg') }}"
                   alt="{{ $item->judul }}">
            @endif
          </div>
          <div class="card-body">
            <p class="card-title">{{ $item->judul }}</p>
            <p class="berita-meta">
              {{ $item->penulis ?? 'Admin' }} &middot;
              {{ $item->tanggal ? \Carbon\Carbon::parse($item->tanggal)->translatedFormat('d M Y') : '-' }}
            </p>
            <p class="card-text">{{ Str::limit(strip_tags($item->isi), 110, '...') }}</p>
            <a href="{{ route('berita.show', $item->id) }}" class="btn-baca">Baca Selengkapnya</a>
          </div>
        </div>
      </div>
      @empty
      <div class="col-12 empty-state">Belum ada berita.</div>
      @endforelse
    </div>

  </div>
</section>

@endsection