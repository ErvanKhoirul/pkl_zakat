@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Edit Program</div>
  <div class="card-body">
    <form action="{{ route('programs.update', $program->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="form-group mb-3">
        <label>Nama Program</label>
        <input type="text" name="nama_program" class="form-control" value="{{ $program->nama_program }}" required>
      </div>

      <div class="form-group mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $program->deskripsi }}</textarea>
      </div>

      <div class="form-group mb-3">
        <label>Anggaran Dibutuhkan</label>
        <input type="number" step="0.01" name="anggaran" class="form-control" value="{{ $program->anggaran }}" required>
      </div>

      <div class="form-group mb-3">
        <label>Dana Terkumpul</label>
        <input type="number" step="0.01" name="dana_terkumpul" class="form-control" value="{{ $program->dana_terkumpul }}">
      </div>

      <div class="form-group mb-3">
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control" value="{{ $program->tanggal_mulai }}" required>
      </div>

      <div class="form-group mb-3">
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control" value="{{ $program->tanggal_selesai }}">
      </div>

      <div class="form-group mb-3">
        <label>Gambar Program</label><br>
        @if($program->foto)
          <img src="{{ asset('storage/foto_program/' . $program->foto) }}" alt="Program Image" width="100" class="mb-2">
        @endif
        <input type="file" name="foto" class="form-control">
      </div>

      <div class="form-group mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
          <option value="aktif" {{ $program->status == 'aktif' ? 'selected' : '' }}>Aktif</option>
          <option value="nonaktif" {{ $program->status == 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
        </select>
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="{{ route('programs.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
