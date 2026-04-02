@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">
    <h4>Tambah Berita</h4>
  </div>
  <div class="card-body">
    @if ($errors->any())
      <div class="alert alert-danger">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('beritas.store') }}" method="POST" enctype="multipart/form-data">
      @csrf

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ old('judul') }}" required>
      </div>

      <div class="mb-3">
        <label for="isi" class="form-label">Isi Berita</label>
        <textarea name="isi" rows="5" class="form-control" required>{{ old('isi') }}</textarea>
      </div>

      <div class="mb-3">
        <label for="penulis" class="form-label">Penulis</label>
        <input type="text" name="penulis" class="form-control" value="{{ old('penulis', 'Admin') }}">
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', date('Y-m-d')) }}">
      </div>

      <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" class="form-control" required>
          <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
          <option value="publish" {{ old('status') == 'publish' ? 'selected' : '' }}>Publish</option>
        </select>
      </div>

      {{-- UPLOAD GAMBAR --}}
      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
        <img id="preview" src="#" alt="Preview" style="display:none; max-width:200px; margin-top:10px;" />
      </div>

      {{-- UPLOAD VIDEO --}}
      <div class="mb-3">
        <label for="video" class="form-label">Upload Video (Opsional)</label>
        <input type="file" name="video" class="form-control" accept="video/*" onchange="previewVideo(event)">
        <p id="videoName" style="margin-top:10px; display:none; font-style:italic;"></p>
      </div>

      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="{{ route('beritas.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
  </div>
</div>

<script>
  function previewImage(event) {
    const reader = new FileReader();
    reader.onload = function(){
      const output = document.getElementById('preview');
      output.src = reader.result;
      output.style.display = 'block';
    };
    reader.readAsDataURL(event.target.files[0]);
  }

  function previewVideo(event) {
    const file = event.target.files[0];
    const videoText = document.getElementById('videoName');

    if (file) {
      videoText.innerHTML = "Video dipilih: <b>" + file.name + "</b>";
      videoText.style.display = 'block';
    } else {
      videoText.style.display = 'none';
    }
  }
</script>
@endsection
