@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Edit Aset Wakaf</div>
  <div class="card-body">
    <form action="{{ route('wakaf_assets.update', $wakafAsset->id) }}" method="POST">
      @csrf @method('PUT')
      <div class="form-group mb-3">
        <label>Donasi Masuk</label>
        <input type="number"
               name="transaksi_id"
               id="transaksi_id"
               class="form-control"
               list="transaksi-options"
               min="1"
               placeholder="Masukkan ID transaksi"
               value="{{ old('transaksi_id', $wakafAsset->transaksi_id) }}"
               required>
        <datalist id="transaksi-options">
          @foreach($incomingDonations as $donation)
            <option value="{{ $donation->id }}" label="{{ $donation->muzakki->nama ?? 'Tanpa Nama' }} - Rp {{ number_format($donation->amount ?? 0, 0, ',', '.') }}">
          @endforeach
        </datalist>
        <small class="text-muted">Isi manual dengan ID transaksi. Saran nama muzakki tersedia sebagai referensi.</small>
      </div>
      <div class="form-group mb-3">
        <label>Nama Aset</label>
        <input type="text" name="nama_aset" class="form-control" value="{{ $wakafAsset->nama_aset }}" required>
      </div>
      <div class="form-group mb-3">
        <label>Jenis Aset</label>
        <input type="text" name="asset_type" class="form-control" value="{{ $wakafAsset->asset_type }}" required>
      </div>
      <div class="form-group mb-3">
        <label>Nilai</label>
        <input type="number" step="0.01" name="value" class="form-control" value="{{ $wakafAsset->value }}" required>
      </div>
      <div class="form-group mb-3">
        <label>Lokasi</label>
        <textarea name="location" class="form-control" required>{{ $wakafAsset->location }}</textarea>
      </div>
      <div class="form-group mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control">{{ $wakafAsset->description }}</textarea>
      </div>
      <button class="btn btn-primary">Update</button>
      <a href="{{ route('wakaf_assets.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

@endsection
