@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Edit Transaksi</div>
  <div class="card-body">
    <form action="{{ route('transaksis.update', $transaksi->id) }}" method="POST">
      @csrf
      @method('PUT')

      {{-- Donatur --}}
      <div class="form-group mb-3">
        <label>Donatur</label>
        <select name="donor_id" class="form-control" required>
          @foreach($donors as $donor)
            <option value="{{ $donor->id }}" {{ $transaksi->donor_id == $donor->id ? 'selected' : '' }}>
              {{ $donor->nama }}
            </option>
          @endforeach
        </select>
      </div>

    {{-- Jenis Zakat --}}
<div class="form-group mb-3">
  <label>Jenis Zakat</label>
  <select name="jenis_zakat_id" class="form-control" required>
    <option value="">-- Pilih Jenis Zakat --</option>
    @foreach($jenisZakat as $zakat)
      <option value="{{ $zakat->id }}" {{ $transaksi->jenis_zakat_id == $zakat->id ? 'selected' : '' }}>
        {{ $zakat->nama ?? $zakat->jenis_zakat }}
      </option>
    @endforeach
  </select>
</div>


      {{-- Jumlah --}}
      <div class="form-group mb-3">
        <label>Jumlah (Rp)</label>
          <input
             type="text"
             id="rupiah"
             class="form-control"
             value="Rp {{ number_format(old('amount', $transaksi->amount), 0, ',', '.') }}"
         required
        >
        <input
          type="hidden"
          name="amount"
          id="amount"
          value="{{ old('amount', $transaksi->amount) }}"
  
        >
      </div>

      {{-- Tanggal --}}
      <div class="form-group mb-3">
        <label>Tanggal</label>
        <input
          type="date"
          name="date"
          class="form-control"
          value="{{ old('date', \Carbon\Carbon::parse($transaksi->date)->format('Y-m-d')) }}"
          required
        >
      </div>

      {{-- Metode Pembayaran --}}
      <div class="form-group mb-3">
        <label>Metode Pembayaran</label>
        <select name="payment_method" class="form-control" required>
          <option value="cash" {{ $transaksi->payment_method == 'cash' ? 'selected' : '' }}>Cash</option>
          <option value="transfer" {{ $transaksi->payment_method == 'transfer' ? 'selected' : '' }}>Transfer</option>
          <option value="online" {{ $transaksi->payment_method == 'online' ? 'selected' : '' }}>Online</option>
        </select>
      </div>

      {{-- Status --}}
      <div class="form-group mb-3">
        <label>Status</label>
        <select name="status" class="form-control" required>
          <option value="pending" {{ $transaksi->status == 'pending' ? 'selected' : '' }}>Pending</option>
          <option value="confirmed" {{ $transaksi->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
          <option value="rejected" {{ $transaksi->status == 'rejected' ? 'selected' : '' }}>Rejected</option>
        </select>
      </div>

      {{-- Keterangan --}}
      <div class="form-group mb-3">
        <label>Keterangan</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $transaksi->description) }}</textarea>
      </div>

      {{-- Tombol --}}
      <button class="btn btn-primary">Update</button>
      <a href="{{ route('transaksis.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
