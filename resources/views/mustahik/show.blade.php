@extends('layouts.user')

@push('styles')
<style>
  /* ── Page Header ── */
  .detail-header {
    background: linear-gradient(135deg, #0a1a14 0%, #0f2d1e 100%);
    padding: 2.5rem 0;
    margin-bottom: 0;
  }
  .detail-header .breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0;
    font-size: 0.8rem;
  }
  .detail-header .breadcrumb-item a {
    color: #5DCAA5;
    text-decoration: none;
  }
  .detail-header .breadcrumb-item.active { color: rgba(255,255,255,0.45); }
  .detail-header .breadcrumb-item + .breadcrumb-item::before { color: rgba(255,255,255,0.25); }

  /* ── Main card ── */
  .detail-wrap {
    background: #f9fafb;
    padding: 2.5rem 0 4rem;
  }
  .detail-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 20px;
    overflow: hidden;
    max-width: 680px;
    margin: 0 auto;
  }

  /* ── Card top banner ── */
  .card-banner {
    background: linear-gradient(135deg, #0f2d1e, #1D9E75);
    padding: 2.5rem 2rem 4.5rem;
    text-align: center;
    position: relative;
  }

  /* ── Avatar ── */
  .avatar-wrap {
    position: relative;
    display: inline-block;
    margin-bottom: 0;
  }
  .avatar-circle {
    width: 96px; height: 96px;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-family: 'Lora', serif;
    font-size: 2rem;
    font-weight: 600;
    color: #fff;
    margin: 0 auto;
    border: 3px solid rgba(255,255,255,0.25);
  }
  .av-0 { background: linear-gradient(135deg, #1D9E75, #0F6E56); }
  .av-1 { background: linear-gradient(135deg, #185FA5, #0C447C); }
  .av-2 { background: linear-gradient(135deg, #854F0B, #633806); }
  .av-3 { background: linear-gradient(135deg, #993556, #72243E); }
  .av-4 { background: linear-gradient(135deg, #534AB7, #3C3489); }

  /* ── Pull-up body ── */
  .card-body-pull {
    padding: 0 2rem 2rem;
    margin-top: -3rem;
    position: relative;
  }
  .pull-inner {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 1.75rem 1.5rem;
    text-align: center;
    margin-bottom: 1.5rem;
  }
  .recipient-name {
    font-family: 'Lora', serif;
    font-size: 1.4rem;
    font-weight: 600;
    color: #111827;
    margin: 1rem 0 0.5rem;
  }

  /* ── Badge ── */
  .badge-mustahik {
    display: inline-block;
    padding: 4px 14px;
    border-radius: 20px;
    font-size: 0.78rem;
    font-weight: 600;
    margin-bottom: 0;
  }
  .badge-Fakir     { background: #E1F5EE; color: #0F6E56; }
  .badge-Miskin    { background: #E6F1FB; color: #185FA5; }
  .badge-Yatim     { background: #FBEAF0; color: #993556; }
  .badge-Amil      { background: #FAEEDA; color: #854F0B; }
  .badge-Muallaf   { background: #EEEDFE; color: #534AB7; }
  .badge-Gharim    { background: #FAECE7; color: #993C1D; }
  .badge-default   { background: #f3f4f6; color: #6b7280; }

  /* ── Info rows ── */
  .info-section-title {
    font-size: 0.7rem;
    font-weight: 600;
    letter-spacing: 1.8px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.75rem;
  }
  .info-list { display: flex; flex-direction: column; gap: 0; }
  .info-row {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 0.85rem 0;
    border-bottom: 1px solid #f3f4f6;
  }
  .info-row:last-child { border-bottom: none; padding-bottom: 0; }
  .info-icon {
    width: 34px; height: 34px;
    border-radius: 9px;
    background: #f3f4f6;
    display: flex; align-items: center; justify-content: center;
    font-size: 0.9rem;
    flex-shrink: 0;
    margin-top: 1px;
  }
  .info-content {}
  .info-label {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 2px;
  }
  .info-value {
    font-size: 0.92rem;
    color: #111827;
    font-weight: 500;
    margin: 0;
    line-height: 1.45;
  }
  .info-value.empty { color: #d1d5db; font-weight: 400; font-style: italic; }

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
    margin-top: 0.5rem;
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
</style>
@endpush

@section('content')

@php
  $initials = collect(explode(' ', $recipient->name))
                ->take(2)->map(fn($w) => strtoupper($w[0]))->join('');
  $badgeClass = 'badge-' . ($recipient->category ?? 'default');
  $validBadges = ['badge-Fakir','badge-Miskin','badge-Yatim','badge-Amil','badge-Muallaf','badge-Gharim'];
  if (!in_array($badgeClass, $validBadges)) $badgeClass = 'badge-default';
  $avatarClass = 'av-' . (crc32($recipient->name) % 5);
@endphp

{{-- ══════════════════════════════
     PAGE HEADER
══════════════════════════════ --}}
<div class="detail-header">
  <div class="container">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('beranda') }}">Home</a></li>
        <li class="breadcrumb-item"><a href="{{ route('mustahik.index') }}">Mustahik</a></li>
        <li class="breadcrumb-item active">{{ $recipient->name }}</li>
      </ol>
    </nav>
  </div>
</div>

{{-- ══════════════════════════════
     DETAIL CARD
══════════════════════════════ --}}
<div class="detail-wrap">
  <div class="container">
    <div class="detail-card">

      {{-- Banner + Avatar --}}
      <div class="card-banner">
        <div class="avatar-wrap">
          <div class="avatar-circle {{ $avatarClass }}">{{ $initials }}</div>
        </div>
      </div>

      {{-- Pull-up content --}}
      <div class="card-body-pull">

        {{-- Nama & badge --}}
        <div class="pull-inner">
          <p class="recipient-name">{{ $recipient->name }}</p>
          <span class="badge-mustahik {{ $badgeClass }}">
            {{ $recipient->category ?? 'Tidak ada kategori' }}
          </span>
        </div>

        {{-- Info detail --}}
        <p class="info-section-title">Informasi Lengkap</p>
        <div class="info-list">

          <div class="info-row">
            <div class="info-icon">🎓</div>
            <div class="info-content">
              <p class="info-label">Pendidikan</p>
              <p class="info-value {{ $recipient->education_level ? '' : 'empty' }}">
                {{ $recipient->education_level ?? 'Tidak tersedia' }}
              </p>
            </div>
          </div>

          <div class="info-row">
            <div class="info-icon">🪪</div>
            <div class="info-content">
              <p class="info-label">Nomor Induk</p>
              <p class="info-value {{ $recipient->no_induk ? '' : 'empty' }}">
                {{ $recipient->no_induk ?? 'Tidak tersedia' }}
              </p>
            </div>
          </div>

          <div class="info-row">
            <div class="info-icon">📋</div>
            <div class="info-content">
              <p class="info-label">Keterangan</p>
              <p class="info-value {{ $recipient->description ? '' : 'empty' }}">
                {{ $recipient->description ?? 'Tidak ada keterangan' }}
              </p>
            </div>
          </div>

        </div>

        {{-- Kembali --}}
        <a href="{{ route('mustahik.index') }}" class="btn-back">
          <span class="btn-back-arrow">←</span>
          Kembali ke Daftar Mustahik
        </a>

      </div>
    </div>
  </div>
</div>

@endsection