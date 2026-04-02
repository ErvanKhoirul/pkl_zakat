@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Tambah Program</div>
  <div class="card-body">
    <form action="{{ route('programs.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="form-group mb-3">
        <label>Nama Program</label>
        <input type="text" name="nama_program" class="form-control" required>
      </div>

      <div class="form-group mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control"></textarea>
      </div>

      <div class="form-group mb-3">
        <label>Anggaran Dibutuhkan</label>
        <input type="number" step="0.01" name="anggaran" class="form-control" required>
      </div>

      <div class="form-group mb-3">
        <label>Dana Terkumpul</label>
        <input type="number" step="0.01" name="dana_terkumpul" class="form-control" value="0">
      </div>

      <div class="form-group mb-3">
        <label>Tanggal Mulai</label>
        <input type="date" name="tanggal_mulai" class="form-control" required>
      </div>

      <div class="form-group mb-3">
        <label>Tanggal Selesai</label>
        <input type="date" name="tanggal_selesai" class="form-control">
      </div>

      <div class="form-group mb-3">
        <label>Gambar Program</label>
        <input type="file" name="foto" class="form-control">
      </div>

      <div class="form-group mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
          <option value="aktif" selected>Aktif</option>
          <option value="nonaktif">Nonaktif</option>
        </select>
      </div>

      <button class="btn btn-success">Simpan</button>
      <a href="{{ route('programs.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
