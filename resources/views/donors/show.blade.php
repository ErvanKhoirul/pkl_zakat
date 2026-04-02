@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">
    <h5>Detail Donor</h5>
  </div>

  <div class="card-body">

    <table class="table table-bordered">
      <tr><th>Nama Donor</th><td>{{ $donor->nama }}</td></tr>
      <tr><th>Nama Keluarga</th><td>{{ $donor->nama_keluarga }}</td></tr>
      <tr><th>Alamat</th><td>{{ $donor->alamat }}</td></tr>
      <tr><th>Telepon</th><td>{{ $donor->no_telepon }}</td></tr>
      <tr><th>Sosial Media</th><td>{{ $donor->sosial_media }}</td></tr>
      <tr><th>Tipe Donatur</th><td>{{ $donor->tipe_donatur }}</td></tr>
      <tr><th>Donatur</th><td>{{ $donor->donatur }}</td></tr>
      <tr><th>Dibuat Oleh</th><td>{{ $donor->user?->name ?? '-' }}</td></tr>
    </table>

    <a href="{{ route('donors.index') }}" class="btn btn-secondary">Kembali</a>
    <a href="{{ route('donors.edit', $donor->id) }}" class="btn btn-warning">Edit</a>

  </div>
</div>
@endsection
