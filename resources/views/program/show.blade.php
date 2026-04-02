@extends('layouts.user')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-7">

            <div class="card border-0 shadow-lg rounded-4 overflow-hidden">

                {{-- Gambar --}}
                <div class="position-relative">
                    <img src="{{ $program->foto 
                        ? asset('storage/foto_program/' . $program->foto)
                        : 'https://via.placeholder.com/800x400?text=No+Image' }}"
                         class="w-100"
                         style="height: 280px; object-fit: cover;">
                </div>

                <div class="card-body p-4">

                    {{-- Nama --}}
                    <h3 class="fw-bold text-primary mb-2">
                        {{ $program->nama_program }}
                    </h3>

                    {{-- Deskripsi --}}
                    <p class="text-muted">
                        {{ $program->deskripsi }}
                    </p>

                    <hr>

                    {{-- Dana --}}
                    <div class="mb-3">
                        <span class="fw-semibold text-secondary">Dana Terkumpul</span>
                        <div class="fs-3 fw-bold text-dark">
                            Rp {{ number_format($program->dana_terkumpul, 0, ',', '.') }}
                        </div>
                    </div>

                    {{-- Target --}}
                    <div class="text-secondary small mb-3">
                        Target:
                        <strong>Rp {{ number_format($program->anggaran ?? 0, 0, ',', '.') }}</strong>
                    </div>

                    {{-- Perhitungan progress --}}
                    @php
                        $total = $program->dana_terkumpul ?? 0;
                        $target = $program->anggaran ?? 1;
                        $progress = min(100, ($total / $target) * 100);
                    @endphp

                    {{-- Progress Bar --}}
                    <div class="progress rounded-pill" style="height: 12px;">
                        <div class="progress-bar bg-primary"
                             style="width: {{ $progress }}%;">
                        </div>
                    </div>

                    <div class="mt-2 fw-bold text-primary">
                        {{ number_format($progress, 0) }}%
                    </div>

                    <hr>

                    {{-- Status --}}
                    <p class="mb-3">
                        <strong>Status:</strong>
                        @if($program->status == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-danger">Nonaktif</span>
                        @endif
                    </p>
                    
                    {{-- Tombol Donasi --}}
                  <a href="{{ route('donasi.userForm', $program->id) }}"
                   class="btn btn-primary">
                    Donasi Sekarang
                  </a>

                  
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
