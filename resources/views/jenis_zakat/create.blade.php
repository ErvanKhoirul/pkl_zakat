@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Tambah Jenis Zakat</div>
  <div class="card-body">
    <form action="{{ route('jenis_zakat.store') }}" method="POST">
      @csrf
      <div class="form-group mb-3">
        <label>Jenis Zakat</label>
        <select name="jenis_zakat" class="form-control" required>
          <option value="">-- Pilih Jenis Zakat --</option>
          <option value="Zakat Fitrah">Zakat Fitrah</option>
          <option value="Zakat Mal">Zakat Mal</option>
          <option value="Infak">Infak</option>
          <option value="Sedekah">Sedekah</option>
          <option value="Fidyah">Fidyah</option>
          <option value="Yatim">Zakat Yatim</option>
        </select>
      </div>
      <div class="form-group mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="3"></textarea>
      </div>
      <button type="submit" class="btn btn-success">Simpan</button>
      <a href="{{ route('jenis_zakat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
