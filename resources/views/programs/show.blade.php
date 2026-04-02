@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Detail Program</div>
  <div class="card-body">
    <h4>{{ $program->nama_program }}</h4>
    <p>{{ $program->deskripsi }}</p>

    <p><strong>Anggaran Dibutuhkan:</strong> Rp {{ number_format($program->anggaran, 0, ',', '.') }}</p>
    <p><strong>Dana Terkumpul:</strong> Rp {{ number_format($program->dana_terkumpul, 0, ',', '.') }}</p>
    <p><strong>Tanggal Mulai:</strong> {{ $program->tanggal_mulai }}</p>
    <p><strong>Tanggal Selesai:</strong> {{ $program->tanggal_selesai ?? '-' }}</p>
    <p><strong>Status:</strong> 
      <span class="badge bg-{{ $program->status == 'aktif' ? 'success' : 'secondary' }}">
        {{ ucfirst($program->status) }}
      </span>
    </p>

    @if($program->foto)
      <p><strong>Gambar:</strong></p>
      <img src="{{ asset('storage/foto_program/' . $program->foto) }}" alt="Foto Program" width="300">
    @endif

    <div class="mt-3">
      <a href="{{ route('programs.index') }}" class="btn btn-secondary">Kembali</a>
      <a href="{{ route('programs.edit', $program->id) }}" class="btn btn-warning">Edit</a>
    </div>
  </div>
</div>
@endsection
