@extends('layouts.user')

@section('title', 'Kontak Kami')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<style>
  /* ── Header ── */
  .kontak-header {
    background: linear-gradient(135deg, #0a1a14 0%, #0f2d1e 100%);
    padding: 3rem 0 2.5rem;
    text-align: center;
  }
  .kontak-header .eyebrow {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: #5DCAA5;
    display: block;
    margin-bottom: 0.5rem;
  }
  .kontak-header h1 {
    font-family: 'Lora', serif;
    font-size: clamp(1.7rem, 3.5vw, 2.3rem);
    font-weight: 600;
    color: #fff;
    margin: 0 0 0.6rem;
  }
  .kontak-header p {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.5);
    max-width: 480px;
    margin: 0 auto;
  }

  /* ── Wrap ── */
  .kontak-wrap { background: #f9fafb; padding: 3rem 0 4rem; }

  /* ── Alert sukses ── */
  .alert-sukses {
    background: #E1F5EE;
    border: 1px solid #9FE1CB;
    border-radius: 12px;
    color: #0F6E56;
    padding: 0.9rem 1.25rem;
    font-size: 0.9rem;
    font-weight: 500;
    text-align: center;
    margin-bottom: 1.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
  }

  /* ── Cards ── */
  .kontak-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 18px;
    overflow: hidden;
    height: 100%;
  }
  .kontak-card-header {
    background: linear-gradient(135deg, #0f2d1e, #1a4a30);
    padding: 1.4rem 1.6rem;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .kontak-card-header-icon {
    width: 36px; height: 36px;
    border-radius: 10px;
    background: rgba(255,255,255,0.12);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    flex-shrink: 0;
  }
  .kontak-card-header h2 {
    font-size: 0.95rem;
    font-weight: 600;
    color: #fff;
    margin: 0;
  }
  .kontak-card-body { padding: 1.6rem; }

  /* ── Form ── */
  .form-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.4rem;
    display: block;
  }
  .form-control {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    font-size: 0.9rem;
    padding: 0.6rem 0.9rem;
    color: #111827;
    width: 100%;
    transition: border-color 0.15s, box-shadow 0.15s;
    background: #fff;
    font-family: inherit;
  }
  .form-control:focus {
    outline: none;
    border-color: #1D9E75;
    box-shadow: 0 0 0 3px rgba(29,158,117,0.12);
  }
  textarea.form-control { resize: vertical; min-height: 130px; }
  .form-group { margin-bottom: 1.1rem; }

  .btn-kirim {
    width: 100%;
    padding: 0.7rem;
    background: #1D9E75;
    color: #fff;
    border: none;
    border-radius: 10px;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: background 0.15s;
    font-family: inherit;
    margin-top: 0.25rem;
  }
  .btn-kirim:hover { background: #0F6E56; }

  /* ── Info kontak ── */
  .info-list { display: flex; flex-direction: column; gap: 0; }
  .info-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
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
  }
  .info-label {
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 3px;
  }
  .info-value {
    font-size: 0.9rem;
    color: #111827;
    font-weight: 500;
    margin: 0;
    line-height: 1.5;
  }
  .info-value a {
    color: #1D9E75;
    text-decoration: none;
    font-weight: 600;
  }
  .info-value a:hover { color: #0F6E56; }

  /* ── Jam operasional ── */
  .jam-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 0.5rem 0;
    font-size: 0.875rem;
    border-bottom: 1px solid #f3f4f6;
  }
  .jam-row:last-child { border-bottom: none; }
  .jam-hari { color: #6b7280; }
  .jam-waktu {
    font-weight: 500;
    color: #111827;
    font-size: 0.83rem;
  }
  .jam-tutup { color: #9ca3af; font-style: italic; }

  /* ── Divider ── */
  .info-divider {
    height: 1px;
    background: #f3f4f6;
    margin: 1rem 0;
  }

  /* ── Sosmed ── */
  .sosmed-label {
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.75rem;
    display: block;
  }
  .sosmed-grid { display: flex; gap: 10px; }
  .sosmed-btn {
    width: 40px; height: 40px;
    border-radius: 10px;
    border: 1px solid #e5e7eb;
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem;
    text-decoration: none;
    color: #374151;
    transition: all 0.15s;
  }
  .sosmed-btn:hover { border-color: #1D9E75; color: #1D9E75; background: #f0fdf9; }
  .sosmed-btn.wa:hover  { border-color: #25D366; color: #25D366; background: #f0fff6; }
  .sosmed-btn.ig:hover  { border-color: #E1306C; color: #E1306C; background: #fff0f5; }
  .sosmed-btn.fb:hover  { border-color: #1877F2; color: #1877F2; background: #f0f5ff; }
  .sosmed-btn.tw:hover  { border-color: #1DA1F2; color: #1DA1F2; background: #f0f8ff; }

  /* ── Maps ── */
  .maps-section { margin-top: 2rem; }
  .maps-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 18px;
    overflow: hidden;
  }
  .maps-card-header {
    padding: 1.2rem 1.6rem;
    border-bottom: 1px solid #f3f4f6;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .maps-card-header span {
    font-size: 0.92rem;
    font-weight: 600;
    color: #111827;
  }
  .maps-card-header small {
    font-size: 0.78rem;
    color: #9ca3af;
    margin-left: auto;
  }
  .maps-frame {
    width: 100%;
    height: 340px;
    border: none;
    display: block;
  }
</style>
@endpush

@section('content')

@php
  $nomor_wa = '6289530352825';
  $pesan    = urlencode('Halo, saya ingin bertanya tentang zakat dan donasi di Yayasan Assalaam.');
  $link_wa  = "https://wa.me/{$nomor_wa}?text={$pesan}";
@endphp

{{-- ══════════════════════════════
     HEADER
══════════════════════════════ --}}
<div class="kontak-header">
  <div class="container">
    <span class="eyebrow">Hubungi Kami</span>
    <h1>Kontak & Informasi</h1>
    <p>Kami siap membantu Anda menyalurkan zakat, infaq, dan sedekah untuk yang membutuhkan.</p>
  </div>
</div>

{{-- ══════════════════════════════
     KONTEN
══════════════════════════════ --}}
<div class="kontak-wrap">
  <div class="container">

    {{-- Alert sukses --}}
    @if(session('success'))
      <div class="alert-sukses">
        <i class="bi bi-check-circle-fill"></i>
        {{ session('success') }}
      </div>
    @endif

    <div class="row g-4">

      {{-- ── Form Kirim Pesan ── --}}
      <div class="col-md-6">
        <div class="kontak-card">
          <div class="kontak-card-header">
            <div class="kontak-card-header-icon">✉️</div>
            <h2>Kirim Pesan</h2>
          </div>
          <div class="kontak-card-body">
            <form action="{{ route('kontak.kirim') }}" method="POST">
              @csrf
              <div class="form-group">
                <label for="nama" class="form-label">Nama Lengkap</label>
                <input type="text" name="nama" id="nama"
                       class="form-control" placeholder="Masukkan nama lengkap" required>
              </div>
              <div class="form-group">
                <label for="email" class="form-label">Alamat Email</label>
                <input type="email" name="email" id="email"
                       class="form-control" placeholder="nama@email.com" required>
              </div>
              <div class="form-group">
                <label for="pesan" class="form-label">Pesan Anda</label>
                <textarea name="pesan" id="pesan" rows="5"
                          class="form-control"
                          placeholder="Tulis pesan Anda di sini..." required></textarea>
              </div>
              <button type="submit" class="btn-kirim">Kirim Pesan</button>
            </form>
          </div>
        </div>
      </div>

      {{-- ── Info Kontak ── --}}
      <div class="col-md-6">
        <div class="kontak-card">
          <div class="kontak-card-header">
            <div class="kontak-card-header-icon">📋</div>
            <h2>Informasi Kontak</h2>
          </div>
          <div class="kontak-card-body">

            <div class="info-list">
              <div class="info-row">
                <div class="info-icon">📍</div>
                <div>
                  <p class="info-label">Alamat</p>
                  <p class="info-value">Jl. Sasak Gantung, Kota Bandung<br>Jawa Barat</p>
                </div>
              </div>
              <div class="info-row">
                <div class="info-icon">📱</div>
                <div>
                  <p class="info-label">WhatsApp</p>
                  <p class="info-value">
                    <a href="{{ $link_wa }}" target="_blank" rel="noopener">
                      0895-3035-2825
                    </a>
                  </p>
                </div>
              </div>
              <div class="info-row">
                <div class="info-icon">📧</div>
                <div>
                  <p class="info-label">Email</p>
                  <p class="info-value">
                    <a href="mailto:info@zakatyatim.or.id">info@zakatyatim.or.id</a>
                  </p>
                </div>
              </div>
            </div>

            <div class="info-divider"></div>

            <p class="info-label" style="margin-bottom:0.6rem;">Jam Operasional</p>
            <div class="jam-row">
              <span class="jam-hari">Senin – Jumat</span>
              <span class="jam-waktu">08.00 – 16.00 WIB</span>
            </div>
            <div class="jam-row">
              <span class="jam-hari">Sabtu</span>
              <span class="jam-waktu">08.00 – 12.00 WIB</span>
            </div>
            <div class="jam-row">
              <span class="jam-hari">Minggu</span>
              <span class="jam-tutup">Tutup</span>
            </div>

            <div class="info-divider"></div>

            <span class="sosmed-label">Ikuti Kami</span>
            <div class="sosmed-grid">
              <a href="#" class="sosmed-btn fb" title="Facebook">
                <i class="bi bi-facebook"></i>
              </a>
              <a href="https://www.instagram.com/ervnnsnii/" target="_blank"
                 rel="noopener" class="sosmed-btn ig" title="Instagram">
                <i class="bi bi-instagram"></i>
              </a>
              <a href="#" class="sosmed-btn tw" title="Twitter / X">
                <i class="bi bi-twitter-x"></i>
              </a>
              <a href="{{ $link_wa }}" target="_blank" rel="noopener"
                 class="sosmed-btn wa" title="WhatsApp">
                <i class="bi bi-whatsapp"></i>
              </a>
            </div>

          </div>
        </div>
      </div>

    </div>

    {{-- ══════════════════════════════
         MAPS
    ══════════════════════════════ --}}
    <div class="maps-section">
      <div class="maps-card">
        <div class="maps-card-header">
          <span>📍 Lokasi Kami</span>
          <small>Jl. Sasak Gantung, Kota Bandung</small>
        </div>
        <iframe
          class="maps-frame"
          src="https://www.google.com/maps?q=Jl.+Sasak+Gantung,+Kota+Bandung,+Jawa+Barat&output=embed"
          allowfullscreen loading="lazy"
          referrerpolicy="no-referrer-when-downgrade">
        </iframe>
      </div>
    </div>

  </div>
</div>

@endsection