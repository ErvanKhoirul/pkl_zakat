@extends('layouts.user')



@section('content')
<div class="container py-4">
  <h1 class="h4 mb-3">Detail Wakaf Aset</h1>

  <div class="card shadow-sm">
    <div class="card-body">
      <p><strong>Jenis Aset:</strong> {{ $wakaf->asset_type }}</p>
      <p><strong>Nilai Aset:</strong> Rp {{ number_format($wakaf->value, 0, ',', '.') }}</p>
      
      <p>
        <strong>Lokasi:</strong> 
        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($wakaf->location) }}" 
           target="_blank" 
           class="btn btn-sm btn-outline-primary">
          📍 Lihat di Google Maps
        </a>
        <br>
        <span class="text-muted">{{ $wakaf->location }}</span>
      </p>

      <p><strong>Keterangan:</strong> {{ $wakaf->description ?? '-' }}</p>
      <p><strong>Tanggal Dicatat:</strong> {{ $wakaf->created_at->format('d M Y') }}</p>
    </div>
  </div>

  <a href="{{ route('wakaf.index') }}" class="btn btn-secondary mt-3">← Kembali</a>
</div>
@endsection
