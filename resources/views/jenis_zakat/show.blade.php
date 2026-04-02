@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Detail Jenis Zakat</div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr>
        <th>Nama Jenis</th>
        <td>{{ $jenisZakat->jenis_zakat }}</td>
      </tr>
      <tr>
        <th>Deskripsi</th>
        <td>{{ $jenisZakat->description }}</td>
      </tr>
    </table>
    <a href="{{ route('jenis_zakat.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>
@endsection
