@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Tambah Aset Wakaf</div>
  <div class="card-body">
    <form action="{{ route('wakaf_assets.store') }}" method="POST">
      @csrf

      <div class="form-group mb-3">
        <label>Donasi Masuk</label>
        <input type="number"
               name="transaksi_id"
               id="transaksi_id"
               class="form-control"
               list="transaksi-options"
               min="1"
               placeholder="Masukkan ID transaksi"
               value="{{ old('transaksi_id') }}"
               required>
        <datalist id="transaksi-options">
          @foreach($transaksis as $transaksi)
            <option value="{{ $transaksi->id }}" label="{{ $transaksi->muzakki->nama ?? 'Tanpa Nama' }} - Rp {{ number_format($transaksi->amount ?? 0, 0, ',', '.') }}">
          @endforeach
        </datalist>
        <small class="text-muted">Isi manual dengan ID transaksi. Saran nama muzakki akan muncul saat field dipilih.</small>
      </div>

      <div class="form-group mb-3">
        <label>Nama Aset</label>
        <input type="text"
               name="nama_aset"
               class="form-control"
               value="{{ old('nama_aset') }}"
               placeholder="Masukkan nama barang wakaf"
               required>
      </div>

      <div class="form-group mb-3">
        <label>Jenis Aset</label>
        <input type="text"
               name="asset_type"
               class="form-control"
               value="{{ old('asset_type') }}"
               required>
      </div>

      <div class="form-group mb-3">
        <label>Nilai</label>
        <input type="number"
               step="0.01"
               name="value"
               class="form-control"
               value="{{ old('value') }}"
               required>
      </div>

      <div class="form-group mb-3">
        <label>Lokasi</label>
        <textarea name="location"
                  class="form-control"
                  required>{{ old('location') }}</textarea>
      </div>

      <div class="form-group mb-3">
        <label>Deskripsi</label>
        <textarea name="description"
                  class="form-control">{{ old('description') }}</textarea>
      </div>

      <button class="btn btn-success">Simpan</button>
      <a href="{{ route('wakaf_assets.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

@endsection
