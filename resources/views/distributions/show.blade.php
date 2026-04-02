@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Detail Distribusi</div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr>
        <th>Penerima</th>
        <td>{{ $distribution->recipient->name }}</td>
      </tr>
      <tr>
        <th>Program</th>
        <td>{{ $distribution->program->nama_program ?? '-' }}</td>
      </tr>
      <tr>
        <th>Jenis Zakat</th>
        <td>{{ $distribution->jenisZakat->jenis_zakat }}</td>
      </tr>
      <tr>
        <th>Jumlah</th>
        <td>Rp {{ number_format($distribution->amount, 0, ',', '.') }}</td>
      </tr>
      <tr>
        <th>Tanggal</th>
        <td>{{ $distribution->date }}</td>
      </tr>
      <tr>
        <th>Keterangan</th>
        <td>{{ $distribution->description ?? '-' }}</td>
      </tr>
    </table>
    <a href="{{ route('distributions.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>
@endsection
