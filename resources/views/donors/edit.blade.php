@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>Edit Donor</h5>
  </div>

  <div class="card-body">
    <form action="{{ route('donors.update', $donor->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama"
               value="{{ $donor->nama }}"
               class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Nama Keluarga</label>
        <input type="text" name="nama_keluarga"
               value="{{ $donor->nama_keluarga }}"
               class="form-control">
      </div>

      <div class="mb-3">
        <label>Alamat</label>
        <textarea name="alamat"
                  class="form-control">{{ $donor->alamat }}</textarea>
      </div>

      <div class="mb-3">
        <label>No Telepon</label>
        <input type="text" name="no_telepon"
               value="{{ $donor->no_telepon }}"
               class="form-control">
      </div>

      <div class="mb-3">
        <label>Sosial Media</label>
        <input type="text" name="sosial_media"
               value="{{ $donor->sosial_media }}"
               class="form-control">
      </div>

      <div class="mb-3">
        <label>Tipe Donatur</label>
        <input type="text" name="tipe_donatur"
               value="{{ $donor->tipe_donatur }}"
               class="form-control">
      </div>

      <div class="mb-3">
        <label>Donatur</label>
        <input type="text" name="donatur"
               value="{{ $donor->donatur }}"
               class="form-control">
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="{{ route('donors.index') }}" class="btn btn-secondary">Batal</a>

    </form>
  </div>
</div>
@endsection