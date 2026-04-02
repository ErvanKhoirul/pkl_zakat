@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Edit Jenis Zakat</div>
  <div class="card-body">
    <form action="{{ route('jenis_zakat.update', $jenisZakat->id) }}" method="POST">
      @csrf
      @method('PUT')
      @extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">Edit Jenis Zakat</div>
  <div class="card-body">
    <form action="{{ route('jenis_zakat.update', $jenisZakat->id) }}" method="POST">
      @csrf
      @method('PUT')

      <div class="form-group mb-3">
        <label>Jenis Zakat</label>
        <select name="jenis_zakat" class="form-control" required>
          <option value="Zakat Fitrah" {{ $jenisZakat->jenis_zakat == 'Zakat Fitrah' ? 'selected' : '' }}>Zakat Fitrah</option>
          <option value="Zakat Mal" {{ $jenisZakat->jenis_zakat == 'Zakat Mal' ? 'selected' : '' }}>Zakat Mal</option>
          <option value="Infak" {{ $jenisZakat->jenis_zakat == 'Infak' ? 'selected' : '' }}>Infak</option>
          <option value="Sedekah" {{ $jenisZakat->jenis_zakat == 'Sedekah' ? 'selected' : '' }}>Sedekah</option>
          <option value="Fidyah" {{ $jenisZakat->jenis_zakat == 'Fidyah' ? 'selected' : '' }}>Fidyah</option>
          <option value="Yatim" {{ $jenisZakat->jenis_zakat == 'Yatim' ? 'selected' : '' }}>Zakat Yatim</option>
        </select>
      </div>

      <div class="form-group mb-3">
        <label>Deskripsi</label>
        <textarea name="description" class="form-control" rows="3">{{ $jenisZakat->description }}</textarea>
      </div>

      <button type="submit" class="btn btn-primary">Update</button>
      <a href="{{ route('jenis_zakat.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>
@endsection