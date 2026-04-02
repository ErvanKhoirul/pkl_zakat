@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Edit Distribusi</div>
  <div class="card-body">
    <form action="{{ route('distributions.update', $distribution->id) }}" method="POST">
      @csrf @method('PUT')

      <div class="form-group mb-3">
        <label>Penerima</label>
        <select name="recipient_id" class="form-control" required>
          @foreach($recipients as $recipient)
            <option value="{{ $recipient->id }}" {{ $distribution->recipient_id == $recipient->id ? 'selected' : '' }}>
              {{ $recipient->name }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Program</label>
        <select name="program_id" class="form-control">
          <option value="">-- Tidak ada Program --</option>
          @foreach($programs as $program)
            <option value="{{ $program->id }}" {{ $distribution->program_id == $program->id ? 'selected' : '' }}>
             {{ $program->nama_program }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Jenis Zakat</label>
        <select name="jenis_zakat_id" class="form-control" required>
          @foreach($jenisZakat as $jenis)
            <option value="{{ $jenis->id }}" {{ $distribution->jenis_zakat_id == $jenis->id ? 'selected' : '' }}>
              {{ $jenis->jenis_zakat }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Jumlah</label>
        <input type="number" step="0.01" name="amount" class="form-control" value="{{ $distribution->amount }}" required>
      </div>

      <div class="form-group mb-3">
        <label>Tanggal</label>
        <input type="date" name="date" class="form-control" value="{{ $distribution->date }}" required>
      </div>

      <div class="form-group mb-3">
        <label>Keterangan</label>
        <textarea name="description" class="form-control">{{ $distribution->description }}</textarea>
      </div>

      <button class="btn btn-primary">Update</button>
      <a href="{{ route('distributions.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection
