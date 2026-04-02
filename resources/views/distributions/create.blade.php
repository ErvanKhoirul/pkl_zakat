@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Tambah Distribusi</div>
  <div class="card-body">
    <form action="{{ route('distributions.store') }}" method="POST">
      @csrf

      <div class="form-group mb-3">
        <label>Penerima</label>
        <select name="recipient_id" class="form-control" required>
          <option value="">-- Pilih Penerima --</option>
          @foreach($recipients as $recipient)
            <option value="{{ $recipient->id }}">{{ $recipient->name }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Program</label>
        <select name="program_id" class="form-control">
          <option value="">-- Tidak ada Program --</option>
          @foreach($programs as $program)
            <option value="{{ $program->id }}">{{ $program->nama_program }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Jenis Zakat</label>
        <select name="jenis_zakat_id" class="form-control" required>
          <option value="">-- Pilih Jenis Zakat --</option>
          @foreach($jenisZakat as $jenis)
            <option value="{{ $jenis->id }}">{{ $jenis->jenis_zakat }}</option>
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
        <label>Keterangan</label>
        <textarea name="description" class="form-control"></textarea>
      </div>

      <button class="btn btn-success">Simpan</button>
      <a href="{{ route('distributions.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
