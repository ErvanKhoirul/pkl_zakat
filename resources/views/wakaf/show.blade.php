@extends('layouts.user')

@push('styles')
<style>
  /* ── Header ── */
  .detail-header {
    background: linear-gradient(135deg, #0a1a14 0%, #0f2d1e 100%);
    padding: 2.5rem 0;
  }
  .detail-header .breadcrumb {
    background: transparent;
    padding: 0; margin: 0;
    font-size: 0.8rem;
  }
  .detail-header .breadcrumb-item a { color: #5DCAA5; text-decoration: none; }
  .detail-header .breadcrumb-item.active { color: rgba(255,255,255,0.45); }
  .detail-header .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.25); }

  /* ── Wrap ── */
  .detail-wrap { background: #f9fafb; padding: 2.5rem 0 4rem; }

  /* ── Card ── */
  .wakaf-detail-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 20px;
    overflow: hidden;
    max-width: 720px;
    margin: 0 auto;
  }

  /* ── Banner ── */
  .card-banner {
    background: linear-gradient(135deg, #0f2d1e, #1D9E75);
    padding: 2.25rem 2rem;
    display: flex;
    align-items: center;
    gap: 1.25rem;
  }
  .banner-icon {
    width: 64px; height: 64px;
    border-radius: 16px;
    background: rgba(255,255,255,0.12);
    border: 1px solid rgba(255,255,255,0.18);
    display: flex; align-items: center; justify-content: center;
    font-size: 1.75rem;
    flex-shrink: 0;
  }
  .banner-text {}
  .banner-label {
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #5DCAA5;
    margin-bottom: 0.3rem;
  }
  .banner-title {
    font-family: 'Lora', serif;
    font-size: 1.35rem;
    font-weight: 600;
    color: #fff;
    margin: 0 0 0.3rem;
    line-height: 1.3;
  }
  .banner-value {
    font-size: 1rem;
    font-weight: 600;
    color: rgba(255,255,255,0.75);
    margin: 0;
  }

  /* ── Body ── */
  .card-content { padding: 2rem; }

  /* ── Section title ── */
  .section-label {
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.85rem;
    display: block;
  }

  /* ── Info list ── */
  .info-list { display: flex; flex-direction: column; margin-bottom: 1.75rem; }
  .info-row {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 0.9rem 0;
    border-bottom: 1px solid #f3f4f6;
  }
  .info-row:first-child { padding-top: 0; }
  .info-row:last-child { border-bottom: none; padding-bottom: 0; }
  .info-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: #f3f4f6;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.95rem;
    flex-shrink: 0;
    margin-top: 1px;
  }
  .info-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 3px;
  }
  .info-value {
    font-size: 0.92rem;
    color: #111827;
    font-weight: 500;
    margin: 0;
    line-height: 1.5;
  }
  .info-value.empty { color: #d1d5db; font-weight: 400; font-style: italic; }
  .info-value.highlight { color: #1D9E75; font-size: 1.05rem; }

  /* ── Maps button ── */
  .btn-maps {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 5px 12px;
    background: #E1F5EE;
    color: #0F6E56;
    border-radius: 8px;
    font-size: 0.78rem;
    font-weight: 600;
    text-decoration: none;
    margin-top: 4px;
    transition: background 0.15s;
  }
  .btn-maps:hover { background: #c8eedd; color: #0F6E56; }

  /* ── Keterangan box ── */
  .keterangan-box {
    background: #f9fafb;
    border: 1px solid #f0f0f0;
    border-radius: 12px;
    padding: 1rem 1.25rem;
    font-size: 0.9rem;
    color: #374151;
    line-height: 1.7;
    margin-bottom: 1.75rem;
  }
  .keterangan-box.empty { color: #9ca3af; font-style: italic; }

  /* ── Divider ── */
  .detail-divider {
    height: 1px;
    background: #f3f4f6;
    margin: 0 0 1.75rem;
  }

  /* ── Back button ── */
  .btn-back {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    width: 100%;
    padding: 0.7rem;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    font-size: 0.875rem;
    font-weight: 500;
    color: #374151;
    text-decoration: none;
    background: transparent;
    transition: all 0.15s;
  }
  .btn-back:hover {
    background: #f0fdf9;
    border-color: #1D9E75;
    color: #1D9E75;
  }
  .btn-back-arrow {
    width: 22px; height: 22px;
    border-radius: 50%;
    background: #f3f4f6;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem;
    transition: background 0.15s;
  }
  .btn-back:hover .btn-back-arrow { background: #E1F5EE; }

  /* ── Meta footer ── */
  .card-meta-footer {
    background: #f9fafb;
    border-top: 1px solid #f0f0f0;
    padding: 1rem 2rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 0.5rem;
  }
  .meta-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-size: 0.78rem;
    color: #9ca3af;
  }
  .meta-dot {
    width: 6px; height: 6px;
    border-radius: 50%;
    background: #1D9E75;
  }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════
     PAGE HEADER
══════════════════════════════ --}}
<div class="detail-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('wakaf.index') }}">Wakaf Aset</a></li>
        <li class="breadcrumb-item active">{{ $wakaf->asset_type }}</li>
      </ol>
    </nav>
  </div>
</div>

{{-- ══════════════════════════════
     DETAIL
══════════════════════════════ --}}
<div class="detail-wrap">
  <div class="container">
    <div class="wakaf-detail-card">

      {{-- Banner ── --}}
      <div class="card-banner">
        <div class="banner-icon">🏡</div>
        <div class="banner-text">
          <p class="banner-label">Aset Wakaf</p>
          <h1 class="banner-title">{{ $wakaf->asset_type }}</h1>
          <p class="banner-value">Rp {{ number_format($wakaf->value, 0, ',', '.') }}</p>
        </div>
      </div>

      {{-- Content ── --}}
      <div class="card-content">

        <span class="section-label">Informasi Aset</span>

        <div class="info-list">

          <div class="info-row">
            <div class="info-icon">🏷</div>
            <div>
              <p class="info-label">Jenis Aset</p>
              <p class="info-value">{{ $wakaf->asset_type }}</p>
            </div>
          </div>

          <div class="info-row">
            <div class="info-icon">💰</div>
            <div>
              <p class="info-label">Nilai Aset</p>
              <p class="info-value highlight">Rp {{ number_format($wakaf->value, 0, ',', '.') }}</p>
            </div>
          </div>

          <div class="info-row">
            <div class="info-icon">📍</div>
            <div>
              <p class="info-label">Lokasi</p>
              <p class="info-value">{{ $wakaf->location ?? '-' }}</p>
              @if($wakaf->location)
                <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($wakaf->location) }}"
                   target="_blank" rel="noopener" class="btn-maps">
                  Buka Google Maps →
                </a>
              @endif
            </div>
          </div>

          <div class="info-row">
            <div class="info-icon">📅</div>
            <div>
              <p class="info-label">Tanggal Dicatat</p>
              <p class="info-value">{{ $wakaf->created_at->translatedFormat('d F Y') }}</p>
            </div>
          </div>

        </div>

        <div class="detail-divider"></div>

        <span class="section-label">Keterangan</span>
        <div class="keterangan-box {{ $wakaf->description ? '' : 'empty' }}">
          {{ $wakaf->description ?? 'Tidak ada keterangan untuk aset ini.' }}
        </div>

        <a href="{{ route('wakaf.index') }}" class="btn-back">
          <span class="btn-back-arrow">←</span>
          Kembali ke Daftar Wakaf
        </a>

      </div>

      {{-- Meta footer ── --}}
      <div class="card-meta-footer">
        <span class="meta-pill">
          <span class="meta-dot"></span>
          Yayasan Assalaam Bandung
        </span>
        <span class="meta-pill">
          Dicatat {{ $wakaf->created_at->diffForHumans() }}
        </span>
      </div>

    </div>
  </div>
</div>

@endsection