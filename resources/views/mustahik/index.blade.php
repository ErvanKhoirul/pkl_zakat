@extends('layouts.user')

@section('content')
<div class="container my-5">
    <h2 class="text-center mb-5">🌙 Daftar Mustahik</h2>

    {{-- FORM FILTER / PENCARIAN --}}
    <form method="GET" action="{{ route('mustahik.index') }}" class="mb-4">
        <div class="row g-2">
            {{-- Cari Nama --}}
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" 
                       placeholder="Cari nama mustahik..." class="form-control">
            </div>

            {{-- Filter Kategori --}}
            <div class="col-md-4">
                <select name="category" class="form-select">
                    <option value="">— Semua Kategori —</option>
                    <option value="Yatim" {{ request('category')=='Yatim'?'selected':'' }}>Yatim</option>
                    <option value="Fakir" {{ request('category')=='Fakir'?'selected':'' }}>Fakir</option>
                    <option value="Miskin" {{ request('category')=='Miskin'?'selected':'' }}>Miskin</option>
                    <option value="Amil" {{ request('category')=='Amil'?'selected':'' }}>Amil</option>
                    <option value="Muallaf" {{ request('category')=='Muallaf'?'selected':'' }}>Muallaf</option>
                    <option value="Gharim" {{ request('category')=='Gharim'?'selected':'' }}>Gharim</option>
                    <option value="Fi Sabilillah" {{ request('category')=='Fi Sabilillah'?'selected':'' }}>Fi Sabilillah</option>
                    <option value="Ibnu Sabil" {{ request('category')=='Ibnu Sabil'?'selected':'' }}>Ibnu Sabil</option>
                </select>
            </div>

            {{-- Tombol Cari --}}
            <div class="col-md-1">
                <button class="btn btn-primary w-100">Cari</button>
            </div>
        </div>
    </form>

    {{-- DAFTAR MUSTAHIK --}}
    <div class="row">
        @forelse($recipients as $recipient)
            <div class="col-md-4 mb-4">
                <div class="card shadow-lg border-0 h-100 rounded-3 hover-zoom">
                    <div class="card-body text-center">

                        {{-- Avatar --}}
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($recipient->name) }}&background=random&color=fff&size=120" 
                             alt="Foto Mustahik" 
                             class="rounded-circle mb-3 shadow-sm">

                        {{-- Nama --}}
                        <h5 class="card-title fw-bold">
                            <a href="{{ route('mustahik.show', $recipient->id) }}" 
                               class="text-dark text-decoration-none">
                                {{ $recipient->name }}
                            </a>
                        </h5>

                        {{-- Kategori --}}
                        <span class="badge bg-primary mb-2">
                            {{ $recipient->category ?? 'Tidak ada kategori' }}
                        </span>

                        {{-- Info --}}
                        <p class="card-text text-muted small">
                            <i class="fas fa-map-marker-alt me-1"></i> {{ $recipient->address ?? '-' }} <br>
                            <i class="fas fa-phone-alt me-1"></i> {{ $recipient->phone ?? '-' }}
                        </p>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p class="text-muted">Belum ada mustahik yang terdaftar.</p>
            </div>
        @endforelse
    </div>

    {{-- PAGINATION --}}
    <div class="d-flex justify-content-center mt-4">
        {{ $recipients->onEachSide(1)->links() }}
    </div>

</div>

{{-- CSS efek hover --}}
<style>
    .hover-zoom {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .hover-zoom:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 24px rgba(0,0,0,0.15);
    }
</style>
@endsection
