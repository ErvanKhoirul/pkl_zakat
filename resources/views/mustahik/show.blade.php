@extends('layouts.user')

@section('content')
<div class="container my-5">
    <div class="card shadow-lg border-0 rounded-3">
        <div class="card-body text-center p-5">

            {{-- Avatar --}}
            <img src="https://ui-avatars.com/api/?name={{ urlencode($recipient->name) }}&background=random&color=fff&size=150"
                 class="rounded-circle mb-3 shadow-sm" alt="Foto">

            <h3 class="fw-bold mb-1">{{ $recipient->name }}</h3>

            {{-- Kategori --}}
            <span class="badge bg-primary mb-3">{{ $recipient->category }}</span>

            {{-- Info lengkap --}}
            <div class="text-start mx-auto" style="max-width: 400px;">
                <p class="mb-2">
                    <i class="fas fa-map-marker-alt me-2"></i>
                    <strong>Alamat:</strong><br>
                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($recipient->address) }}"
                       target="_blank"
                       class="text-decoration-none text-primary">
                        {{ $recipient->address ?? '-' }}
                    </a>
                </p>

                <p class="mb-2">
                    <i class="fas fa-phone-alt me-2"></i>
                    <strong>Telepon:</strong> {{ $recipient->phone ?? '-' }}
                </p>

                <p class="mb-2">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Keterangan:</strong> {{ $recipient->description ?? '-' }}
                </p>
            </div>

            {{-- Tombol kembali --}}
            <a href="{{ route('mustahik.index') }}" class="btn btn-secondary mt-4">
                ← Kembali ke Daftar
            </a>
        </div>
    </div>
</div>

@endsection
