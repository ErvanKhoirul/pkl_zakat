@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>Tambah Donor Baru</h5>
  </div>

  <div class="card-body">
    <form action="{{ route('donors.store') }}" method="POST">
      @csrf

      <div class="mb-3">
        <label class="form-label">Nama</label>
        <input type="text" name="nama" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Nama Keluarga</label>
        <input type="text" name="nama_keluarga" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Alamat</label>
        <textarea name="alamat" class="form-control"></textarea>
      </div>

      <div class="mb-3">
        <label class="form-label">No. Telepon</label>
        <input type="text" name="no_telpon" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Sosial Media</label>
        <input type="text" name="sosial_media" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Tipe Donatur</label>
        <input type="text" name="tipe_donatur" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">Donatur</label>
        <input type="text" name="donatur" class="form-control">
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('donors.index') }}" class="btn btn-secondary">Batal</a>

    </form>
  </div>
</div>
@endsection
