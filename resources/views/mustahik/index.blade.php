@extends('layouts.user')

@push('styles')
<link href="https://fonts.googleapis.com/css2?family=Lora:wght@500;600&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
<style>
    body { font-family: 'Plus Jakarta Sans', sans-serif; }

    .page-title { font-family: 'Lora', serif; font-size: 2rem; font-weight: 600; color: #1a1a1a; }
    .page-subtitle { color: #6b7280; font-size: 0.95rem; }

    /* ─── Filter ─── */
    .filter-bar .form-control,
    .filter-bar .form-select {
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 0.55rem 1rem;
        font-size: 0.9rem;
        transition: border-color 0.2s;
    }
    .filter-bar .form-control:focus,
    .filter-bar .form-select:focus {
        border-color: #1D9E75;
        box-shadow: 0 0 0 3px rgba(29,158,117,.12);
    }
    .btn-cari {
        background: #1D9E75;
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 0.55rem 1.4rem;
        font-weight: 500;
        font-size: 0.9rem;
        transition: background 0.2s;
    }
    .btn-cari:hover { background: #0F6E56; color: #fff; }

    /* ─── Card ─── */
    .mustahik-card {
        border: 1px solid #f0f0f0;
        border-radius: 16px;
        padding: 1.75rem 1.25rem 1.25rem;
        text-align: center;
        transition: transform 0.22s ease, border-color 0.22s ease;
        background: #fff;
        height: 100%;
    }
    .mustahik-card:hover {
        transform: translateY(-6px);
        border-color: #5DCAA5;
    }

    /* ─── Avatar ─── */
    .avatar-initials {
        width: 72px; height: 72px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 1.4rem; font-weight: 600;
        margin: 0 auto 1rem;
    }
    .av-0 { background: #E1F5EE; color: #0F6E56; }
    .av-1 { background: #E6F1FB; color: #185FA5; }
    .av-2 { background: #FAEEDA; color: #854F0B; }
    .av-3 { background: #FBEAF0; color: #993556; }
    .av-4 { background: #EEEDFE; color: #534AB7; }

    .card-name {
        font-size: 1rem; font-weight: 600;
        color: #111827; margin-bottom: 0.5rem;
        text-decoration: none; display: block;
    }
    .card-name:hover { color: #1D9E75; }

    /* ─── Badge per kategori ─── */
    .badge-mustahik { border-radius: 20px; font-size: 0.78rem; font-weight: 500; padding: 4px 12px; display: inline-block; margin-bottom: 0.9rem; }
    .badge-Fakir     { background: #E1F5EE; color: #0F6E56; }
    .badge-Miskin    { background: #E6F1FB; color: #185FA5; }
    .badge-Yatim     { background: #FBEAF0; color: #993556; }
    .badge-Amil      { background: #FAEEDA; color: #854F0B; }
    .badge-Muallaf   { background: #EEEDFE; color: #534AB7; }
    .badge-Gharim    { background: #FAECE7; color: #993C1D; }
    .badge-default   { background: #f3f4f6; color: #6b7280; }

    /* ─── Meta info ─── */
    .card-meta { font-size: 0.82rem; color: #6b7280; margin-bottom: 1rem; line-height: 1.9; }
    .meta-dot  { display: inline-block; width: 6px; height: 6px; border-radius: 50%; background: #d1d5db; margin-right: 6px; vertical-align: middle; }

    /* ─── Detail button ─── */
    .btn-detail {
        display: block; width: 100%;
        border: 1px solid #e5e7eb; border-radius: 10px;
        padding: 0.5rem; font-size: 0.85rem; font-weight: 500;
        color: #374151; background: transparent;
        text-decoration: none; text-align: center;
        transition: background 0.15s, border-color 0.15s;
    }
    .btn-detail:hover { background: #f9fafb; border-color: #1D9E75; color: #1D9E75; }

    /* ─── Pagination ─── */
    .pagination .page-link {
        border-radius: 8px !important;
        margin: 0 2px;
        border: 1px solid #e5e7eb;
        color: #374151;
        font-size: 0.875rem;
    }
    .pagination .page-item.active .page-link {
        background: #1D9E75;
        border-color: #1D9E75;
    }
</style>
@endpush

@section('content')
<div class="container my-5">

    {{-- Header --}}
    <div class="text-center mb-5">
        <h2 class="page-title">Daftar Mustahik</h2>
        <p class="page-subtitle">Data penerima zakat &mdash; 8 golongan yang berhak</p>
    </div>

    {{-- Filter --}}
    <form method="GET" action="{{ route('mustahik.index') }}" class="filter-bar mb-4">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <input type="text" name="q" value="{{ request('q') }}"
                       placeholder="Cari nama mustahik..."
                       class="form-control">
            </div>
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">Semua kategori</option>
                    @foreach(['Yatim','Fakir','Miskin','Amil','Muallaf','Gharim','Fi Sabilillah','Ibnu Sabil'] as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                            {{ $cat }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn-cari w-100">Cari</button>
            </div>
        </div>
    </form>

    {{-- Grid Mustahik --}}
    <div class="row g-3">
        @forelse($recipients as $index => $recipient)
            @php
                $initials = collect(explode(' ', $recipient->name))
                                ->take(2)->map(fn($w) => strtoupper($w[0]))->join('');
                $avatarClass = 'av-' . ($index % 5);
                $badgeClass  = 'badge-' . ($recipient->category ?? 'default');
                if (!in_array($badgeClass, [
                    'badge-Fakir','badge-Miskin','badge-Yatim',
                    'badge-Amil','badge-Muallaf','badge-Gharim'
                ])) { $badgeClass = 'badge-default'; }
            @endphp

            <div class="col-md-4 col-sm-6">
                <div class="mustahik-card">

                    {{-- Avatar inisial --}}
                    <div class="avatar-initials {{ $avatarClass }}">{{ $initials }}</div>

                    {{-- Nama --}}
                    <a href="{{ route('mustahik.show', $recipient->id) }}" class="card-name">
                        {{ $recipient->name }}
                    </a>

                    {{-- Badge kategori --}}
                    <span class="badge-mustahik {{ $badgeClass }}">
                        {{ $recipient->category ?? 'Tidak ada kategori' }}
                    </span>

                    {{-- Info --}}
                    <div class="card-meta">
                        <div><span class="meta-dot"></span>{{ $recipient->education_level ?? '-' }}</div>
                        <div><span class="meta-dot"></span>{{ $recipient->no_induk ?? '-' }}</div>
                    </div>

                    {{-- Tombol --}}
                    <a href="{{ route('mustahik.show', $recipient->id) }}" class="btn-detail">
                        Lihat detail
                    </a>

                </div>
            </div>
        @empty
            <div class="col-12 text-center py-5">
                <p class="text-muted">Belum ada mustahik yang terdaftar.</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content: center mt-4">
        {{ $recipients->withQueryString()->onEachSide(1)->links() }}
    </div>

</div>
@endsection