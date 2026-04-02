@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Detail Aset Wakaf</div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr>
        <th>ID Donasi</th>
        <td>{{ $asset->transaksi->id ?? '-' }}</td>
      </tr>
      <tr>
        <th>Nama Aset</th>
        <td>{{ $asset->nama_aset }}</td>
      </tr>
      <tr>
        <th>Jenis Aset</th>
        <td>{{ $asset->asset_type }}</td>
      </tr>
      <tr>
        <th>Nilai</th>
        <td>Rp {{ number_format($asset->value, 2, ',', '.') }}</td>
      </tr>
      <tr>
        <th>Lokasi</th>
        <td>{{ $asset->location }}</td>
      </tr>
      <tr>
        <th>Deskripsi</th>
        <td>{{ $asset->description }}</td>
      </tr>
    </table>
    <a href="{{ route('wakaf_assets.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>
@endsection
