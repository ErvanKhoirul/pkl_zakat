@extends('layouts.user')

@section('content')
<div class="container py-5">

    <h2 class="mb-4">Berita Terbaru</h2>

    <div class="row">
        @forelse ($beritas as $berita)
            <div class="col-md-4 mb-4">
                <div class="card">

                    {{-- TAMPILKAN GAMBAR JIKA ADA --}}
                    @if ($berita->gambar)
                        <img src="{{ asset('storage/foto_berita/' . $berita->gambar) }}" 
                             class="card-img-top" style="height: 200px; object-fit: cover;">
                    @endif

                    {{-- TAMPILKAN VIDEO JIKA ADA --}}
                    @if ($berita->video)
                        <video class="w-100" style="max-height: 200px;" controls>
                            <source src="{{ asset('storage/video_berita/' . $berita->video) }}" type="video/mp4">
                            Browser Anda tidak mendukung video.
                        </video>
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $berita->judul }}</h5>
                        <p class="text-muted" style="font-size: 14px;">
                            {{ \Carbon\Carbon::parse($berita->tanggal)->format('d M Y') }}
                        </p>

                        <p>{{ Str::limit(strip_tags($berita->isi), 100) }}</p>

                        <a href="{{ route('berita.show', $berita->id) }}" class="btn btn-primary btn-sm">
                            Baca Selengkapnya
                        </a>
                    </div>

                </div>
            </div>
        @empty
            <p class="text-center">Belum ada berita.</p>
        @endforelse
    </div>

    <div class="mt-3">
        {{ $beritas->links() }}
    </div>

</div>
@endsection
