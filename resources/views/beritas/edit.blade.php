@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header">
    <h4>Edit Berita</h4>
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

    <form action="{{ route('beritas.update', $berita->id) }}" method="POST" enctype="multipart/form-data">
      @csrf
      @method('PUT')

      <div class="mb-3">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" name="judul" class="form-control" value="{{ old('judul', $berita->judul) }}" required>
      </div>

      <div class="mb-3">
        <label for="isi" class="form-label">Isi Berita</label>
        <textarea name="isi" rows="5" class="form-control" required>{{ old('isi', $berita->isi) }}</textarea>
      </div>

      <div class="mb-3">
        <label for="penulis" class="form-label">Penulis</label>
        <input type="text" name="penulis" class="form-control" value="{{ old('penulis', $berita->penulis) }}">
      </div>

      <div class="mb-3">
        <label for="tanggal" class="form-label">Tanggal</label>
        <input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $berita->tanggal ? \Carbon\Carbon::parse($berita->tanggal)->format('Y-m-d') : date('Y-m-d')) }}">
      </div>

      <div class="mb-3">
        <label for="status" class="form-label">Status</label>
        <select name="status" class="form-control" required>
          <option value="draft" {{ old('status', $berita->status) == 'draft' ? 'selected' : '' }}>Draft</option>
          <option value="publish" {{ old('status', $berita->status) == 'publish' ? 'selected' : '' }}>Publish</option>
        </select>
      </div>

      {{-- Upload Gambar --}}
      <div class="mb-3">
        <label for="gambar" class="form-label">Upload Gambar</label>
        <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
        
        @if($berita->gambar)
          <div class="mt-2">
            <img id="preview" src="{{ asset('storage/foto_berita/'.$berita->gambar) }}" style="max-width:200px;">
          </div>
        @else
          <img id="preview" src="#" style="display:none; max-width:200px; margin-top:10px;" />
        @endif
      </div>

      {{-- Upload Video --}}
      <div class="mb-3">
        <label for="video" class="form-label">Upload Video</label>
        <input type="file" name="video" class="form-control" accept="video/*" onchange="previewVideo(event)">
        
        @if($berita->video)
          <div class="mt-3">
            <video id="videoPreview" width="240" controls>
              <source src="{{ asset('storage/video_berita/'.$berita->video) }}" type="video/mp4">
            </video>
          </div>
        @else
          <video id="videoPreview" width="240" controls style="display:none; margin-top:10px;"></video>
        @endif
      </div>

      <button type="submit" class="btn btn-primary">Update</button>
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
    const video = document.getElementById('videoPreview');

    if (file) {
      const url = URL.createObjectURL(file);
      video.src = url;
      video.style.display = 'block';
    }
  }
</script>
@endsection
