@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Tambah Transaksi</div>
  <div class="card-body">
    <form action="{{ route('transaksis.store') }}" method="POST">
      @csrf

      <div class="form-group mb-3">
        <label>Donatur</label>
        <select name="donor_id" class="form-control" required>
          <option value="">-- Pilih Donatur --</option>
        @foreach($donors as $donor)
        <option value="{{ $donor->id }}">
        {{ $donor->nama }}
      </option>
       @endforeach

        </select>
      </div>

      <div class="form-group mb-3">
        <label>Jenis Zakat</label>
        <select name="jenis_zakat_id" class="form-control" required>
          <option value="">-- Pilih Jenis Zakat --</option>
          @foreach($jenisZakat as $zakat)
            <option value="{{ $zakat->id }}">{{ $zakat->jenis_zakat }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Jumlah</label>
        <input type="number" step="0.01" name="amount" class="form-control" required>
      </div>

      <div class="form-group mb-3">
        <label>Tanggal</label>
        <input type="date" name="date" class="form-control" value="{{ date('Y-m-d') }}" required>
      </div>

      <div class="form-group mb-3">
        <label>Metode Pembayaran</label>
        <select name="payment_method" class="form-control" required>
          <option value="cash">Cash</option>
          <option value="transfer">Transfer</option>
          <option value="online">Online</option>
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
          <option value="pending">Pending</option>
          <option value="confirmed">Confirmed</option>
          <option value="rejected">Rejected</option>
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Keterangan</label>
        <textarea name="description" class="form-control"></textarea>
      </div>

      <button class="btn btn-success">Simpan</button>
      <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
