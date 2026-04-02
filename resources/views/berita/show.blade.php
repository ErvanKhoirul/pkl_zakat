@extends('layouts.user')

@section('content')
<div class="container my-5">
    <div class="text-center mb-4">
        {{-- Judul --}}
        <h2 class="fw-bold">{{ $berita->judul }}</h2>

        {{-- Meta Info --}}
        <p class="text-muted">
            ✍️ Ditulis oleh <span class="text-primary">{{ $berita->penulis ?? 'Admin' }}</span> |
            📅 {{ \Carbon\Carbon::parse($berita->tanggal)->translatedFormat('d F Y') }} |
            🏷️ Kategori : <span class="text-danger">Berita</span>
        </p>
    </div>

   {{-- Gambar --}}
@if($berita->gambar)
    <div class="text-center mb-4">
        <img src="{{ asset('storage/foto_berita/'.$berita->gambar) }}"
             alt="{{ $berita->judul }}"
             class="img-fluid rounded shadow"
             style="max-width: 800px; height: auto;">
    </div>
@endif

{{-- Video --}}
@if($berita->video)
    <div class="text-center mb-4">
        <video controls preload="metadata" style="max-width: 400px; width: 100%; border-radius: 10px;" class="shadow">
            <source src="{{ asset('storage/video_berita/'.$berita->video) }}" type="video/mp4">
            Browser Anda tidak mendukung pemutar video.
        </video>
    </div>
@endif


    {{-- Isi Konten --}}
    <div class="content mb-4" style="line-height: 1.8; font-size: 1.1rem;">
        {!! $berita->isi !!}
    </div>

    <div class="text-start">
        <a href="{{ route('front.index') }}" class="btn btn-success">
            ← Kembali
        </a>
    </div>
</div>
@endsection
