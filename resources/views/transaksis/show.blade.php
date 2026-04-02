@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Detail Transaksi</div>
  <div class="card-body">
    <table class="table table-bordered">
      <tr>
        <th>Donatur</th>
        <td>{{ $transaksi->donor->nama ?? '-' }}</td>
      </tr>
      <tr>
        <th>Jenis Zakat</th>
        <td>{{ $transaksi->jenisZakat->jenis_zakat ?? '-' }}</td>
      </tr>
      <tr>
        <th>Jumlah</th>
        <td>Rp {{ number_format($transaksi->amount, 2, ',', '.') }}</td>
      </tr>
      <tr>
        <th>Tanggal</th>
        <td>{{ $transaksi->date }}</td>
      </tr>
      <tr>
        <th>Metode Pembayaran</th>
        <td>{{ ucfirst($transaksi->payment_method) }}</td>
      </tr>
      <tr>
        <th>Status</th>
        <td>{{ ucfirst($transaksi->status) }}</td>
      </tr>
      <tr>
        <th>Keterangan</th>
        <td>{{ $transaksi->description }}</td>
      </tr>
    </table>
    <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">Kembali</a>
  </div>
</div>
@endsection
