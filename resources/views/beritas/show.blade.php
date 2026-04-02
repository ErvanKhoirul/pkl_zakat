@extends('layouts.dashboard')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between">
        <h4 class="mb-0">Detail Berita</h4>
        <a href="{{ route('beritas.index') }}" class="btn btn-secondary btn-sm">← Kembali</a>
    </div>

    <div class="card-body">

        {{-- Judul --}}
        <h3 class="fw-bold">{{ $berita->judul }}</h3>

        {{-- Informasi Meta --}}
        <p class="text-muted">
            ✍️ Ditulis oleh <strong>{{ $berita->penulis }}</strong> |
            📅 {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }}
        </p>

        {{-- Status --}}
        <span class="badge {{ $berita->status == 'publish' ? 'bg-success' : 'bg-secondary' }}">
            {{ ucfirst($berita->status) }}
        </span>

        <hr>

        {{-- Gambar --}}
        @if($berita->gambar)
            <div class="mb-4">
                <h6>Gambar Berita:</h6>
                <img src="{{ asset('storage/foto_berita/'.$berita->gambar) }}"
                     class="img-fluid rounded shadow"
                     style="max-width: 450px;">
            </div>
        @endif

        {{-- Video --}}
        @if($berita->video)
            <div class="mb-4">
                <h6>Video Berita:</h6>
                <video width="450" controls class="rounded shadow">
                    <source src="{{ asset('storage/video_berita/'.$berita->video) }}" type="video/mp4">
                    Browser Anda tidak mendukung pemutar video.
                </video>
            </div>
        @endif

        {{-- Isi Berita --}}
        <div class="mt-4" style="line-height: 1.7; font-size: 1.05rem;">
            {!! $berita->isi !!}
        </div>

    </div>
</div>
@endsection
