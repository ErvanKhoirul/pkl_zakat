@extends('layouts.user')

@push('styles')
<style>
  /* ── Page Header ── */
  .wakaf-header {
    background: linear-gradient(135deg, #0a1a14 0%, #0f2d1e 100%);
    padding: 3.5rem 0 2.5rem;
    margin-bottom: 2.5rem;
  }
  .wakaf-header .eyebrow {
    font-size: 0.72rem;
    font-weight: 600;
    letter-spacing: 2.5px;
    text-transform: uppercase;
    color: #5DCAA5;
    display: block;
    margin-bottom: 0.5rem;
  }
  .wakaf-header h1 {
    font-family: 'Lora', serif;
    font-size: clamp(1.6rem, 3vw, 2.2rem);
    font-weight: 600;
    color: #fff;
    margin: 0 0 0.4rem;
  }
  .wakaf-header p {
    font-size: 0.9rem;
    color: rgba(255,255,255,0.5);
    margin: 0;
  }

  /* ── Stats strip ── */
  .stats-strip {
    display: flex;
    gap: 1.5rem;
    flex-wrap: wrap;
    margin-top: 1.75rem;
  }
  .stat-item { display: flex; align-items: center; gap: 8px; }
  .stat-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #1D9E75;
    flex-shrink: 0;
  }
  .stat-item span { font-size: 0.8rem; color: rgba(255,255,255,0.5); }
  .stat-item strong { color: #fff; }

  /* ── Filter card ── */
  .filter-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 1.5rem;
    margin-bottom: 2rem;
  }
  .filter-card .form-label {
    font-size: 0.75rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    color: #9ca3af;
    margin-bottom: 0.4rem;
  }
  .filter-card .form-control {
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    font-size: 0.875rem;
    padding: 0.55rem 0.9rem;
    color: #111827;
    transition: border-color 0.15s, box-shadow 0.15s;
  }
  .filter-card .form-control:focus {
    border-color: #1D9E75;
    box-shadow: 0 0 0 3px rgba(29,158,117,0.12);
  }
  .btn-filter {
    background: #1D9E75;
    color: #fff;
    border: none;
    border-radius: 10px;
    padding: 0.55rem 1.4rem;
    font-size: 0.875rem;
    font-weight: 500;
    transition: background 0.15s;
  }
  .btn-filter:hover { background: #0F6E56; color: #fff; }
  .btn-reset {
    background: transparent;
    color: #6b7280;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    padding: 0.55rem 1.2rem;
    font-size: 0.875rem;
    font-weight: 500;
    transition: all 0.15s;
    text-decoration: none;
    display: inline-block;
  }
  .btn-reset:hover { border-color: #9ca3af; color: #374151; }

  /* ── Wakaf cards ── */
  .wakaf-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 16px;
    margin-bottom: 2rem;
  }
  .wakaf-card {
    background: #fff;
    border: 1px solid #f0f0f0;
    border-radius: 16px;
    padding: 1.4rem;
    transition: transform 0.22s ease, border-color 0.22s ease;
    display: flex;
    flex-direction: column;
  }
  .wakaf-card:hover {
    transform: translateY(-5px);
    border-color: #5DCAA5;
  }
  .wakaf-card-top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 1rem;
  }
  .asset-icon {
    width: 46px; height: 46px;
    border-radius: 12px;
    background: #E1F5EE;
    color: #0F6E56;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.2rem;
    flex-shrink: 0;
  }
  .wakaf-num {
    font-size: 0.72rem;
    color: #9ca3af;
    font-weight: 500;
  }
  .wakaf-card h3 {
    font-size: 1rem;
    font-weight: 600;
    color: #111827;
    margin: 0 0 0.3rem;
  }
  .wakaf-value {
    font-size: 1.15rem;
    font-weight: 600;
    color: #1D9E75;
    margin-bottom: 0.75rem;
  }
  .wakaf-meta {
    display: flex;
    flex-direction: column;
    gap: 0.3rem;
    margin-bottom: 1rem;
    flex-grow: 1;
  }
  .meta-row {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 0.82rem;
    color: #6b7280;
  }
  .meta-dot {
    width: 5px; height: 5px;
    border-radius: 50%;
    background: #d1d5db;
    flex-shrink: 0;
  }
  .wakaf-desc {
    font-size: 0.82rem;
    color: #9ca3af;
    border-top: 1px solid #f3f4f6;
    padding-top: 0.75rem;
    margin-bottom: 1rem;
    line-height: 1.55;
    flex-grow: 1;
  }
  .btn-detail-wakaf {
    display: block;
    width: 100%;
    padding: 0.55rem;
    border: 1px solid #e5e7eb;
    border-radius: 10px;
    font-size: 0.85rem;
    font-weight: 500;
    color: #374151;
    text-align: center;
    text-decoration: none;
    background: transparent;
    transition: all 0.15s;
    margin-top: auto;
  }
  .btn-detail-wakaf:hover {
    background: #f0fdf9;
    border-color: #1D9E75;
    color: #1D9E75;
  }

  /* ── Empty state ── */
  .empty-state {
    text-align: center;
    padding: 4rem 1rem;
    border: 1px dashed #e5e7eb;
    border-radius: 16px;
    background: #f9fafb;
  }
  .empty-icon {
    width: 64px; height: 64px;
    background: #E1F5EE;
    border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.75rem;
    margin: 0 auto 1rem;
  }
  .empty-state h4 { font-size: 1rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem; }
  .empty-state p  { font-size: 0.875rem; color: #9ca3af; margin: 0; }

  /* ── Pagination ── */
  .pagination .page-link {
    border-radius: 8px !important;
    margin: 0 2px;
    border: 1px solid #e5e7eb;
    color: #374151;
    font-size: 0.85rem;
    padding: 0.4rem 0.75rem;
  }
  .pagination .page-item.active .page-link {
    background: #1D9E75;
    border-color: #1D9E75;
    color: #fff;
  }
  .pagination .page-link:hover { background: #f0fdf9; color: #1D9E75; }
</style>
@endpush

@section('content')

{{-- ══════════════════════════════
     PAGE HEADER
══════════════════════════════ --}}
<div class="wakaf-header">
  <div class="container">
    <span class="eyebrow">Aset Umat</span>
    <h1>Daftar Wakaf Aset</h1>
    <p>Pengelolaan aset wakaf secara transparan &amp; amanah</p>

    @if($wakaf_assets->total() > 0)
    <div class="stats-strip">
      <div class="stat-item">
        <span class="stat-dot"></span>
        <span><strong>{{ $wakaf_assets->total() }}</strong> total aset terdaftar</span>
      </div>
      <div class="stat-item">
        <span class="stat-dot"></span>
        <span>Halaman <strong>{{ $wakaf_assets->currentPage() }}</strong> dari <strong>{{ $wakaf_assets->lastPage() }}</strong></span>
      </div>
    </div>
    @endif
  </div>
</div>

<div class="container pb-5">

  {{-- ══════════════════════════════
       FILTER
  ══════════════════════════════ --}}
  <div class="filter-card">
    <form method="GET" action="{{ route('wakaf.index') }}">
      <div class="row g-3 align-items-end">
        <div class="col-md-3 col-sm-6">
          <label for="asset_type" class="form-label">Jenis Aset</label>
          <input type="text" name="asset_type" id="asset_type"
                 value="{{ request('asset_type') }}"
                 class="form-control" placeholder="Tanah, Bangunan...">
        </div>
        <div class="col-md-3 col-sm-6">
          <label for="location" class="form-label">Lokasi</label>
          <input type="text" name="location" id="location"
                 value="{{ request('location') }}"
                 class="form-control" placeholder="Jakarta, Bandung...">
        </div>
        <div class="col-md-2 col-sm-6">
          <label for="date_from" class="form-label">Dari Tanggal</label>
          <input type="date" name="date_from" id="date_from"
                 value="{{ request('date_from') }}" class="form-control">
        </div>
        <div class="col-md-2 col-sm-6">
          <label for="date_to" class="form-label">Sampai Tanggal</label>
          <input type="date" name="date_to" id="date_to"
                 value="{{ request('date_to') }}" class="form-control">
        </div>
        <div class="col-md-2">
          <div class="d-flex gap-2">
            <button type="submit" class="btn-filter flex-grow-1">Cari</button>
            <a href="{{ route('wakaf.index') }}" class="btn-reset">Reset</a>
          </div>
        </div>
      </div>
    </form>
  </div>

  {{-- ══════════════════════════════
       GRID ASET
  ══════════════════════════════ --}}
  @if($wakaf_assets->count())

    @php
      $icons = ['🏡','🕌','🌾','🏗','🌿','🏢','🛤','🏫'];
    @endphp

    <div class="wakaf-grid">
      @foreach($wakaf_assets as $index => $asset)
      @php
        $no = $loop->iteration + ($wakaf_assets->currentPage() - 1) * $wakaf_assets->perPage();
      @endphp
      <div class="wakaf-card">
        <div class="wakaf-card-top">
          <div class="asset-icon">{{ $icons[$index % count($icons)] }}</div>
          <span class="wakaf-num">#{{ str_pad($no, 3, '0', STR_PAD_LEFT) }}</span>
        </div>

        <h3>{{ $asset->asset_type }}</h3>
        <p class="wakaf-value">Rp {{ number_format($asset->value, 0, ',', '.') }}</p>

        <div class="wakaf-meta">
          <div class="meta-row">
            <span class="meta-dot"></span>
            {{ $asset->location }}
          </div>
          <div class="meta-row">
            <span class="meta-dot"></span>
            Terdaftar {{ $asset->created_at->translatedFormat('d M Y') }}
          </div>
        </div>

        @if($asset->description)
        <p class="wakaf-desc">{{ Str::limit($asset->description, 80) }}</p>
        @endif

        <a href="{{ route('wakaf.show', $asset->id) }}" class="btn-detail-wakaf">
          Lihat Detail
        </a>
      </div>
      @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-2">
      {{ $wakaf_assets->appends(request()->query())->onEachSide(1)->links() }}
    </div>

  @else

    <div class="empty-state">
      <div class="empty-icon">🏡</div>
      <h4>Belum ada data wakaf</h4>
      <p>Data aset wakaf akan muncul di sini setelah ditambahkan.</p>
    </div>

  @endif

</div>

@endsection