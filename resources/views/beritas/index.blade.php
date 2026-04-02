@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="mb-0">Daftar Berita</h4>
    <a href="{{ route('beritas.create') }}" class="btn btn-primary btn-sm">+ Tambah Berita</a>
  </div>
  <div class="card-body">
    
    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($beritas->count() == 0)
      <div class="alert alert-info">Belum ada berita.</div>
    @else
      <div class="table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="table-dark">
            <tr>
              <th>No</th>
              <th>Judul</th>
              <th>Penulis</th>
              <th>Tanggal</th>
              <th>Status</th>
              <th>Gambar</th>
              <th>Video</th> {{-- TAMBAHAN --}}
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($beritas as $key => $berita)
            <tr>
              <td>{{ $beritas->firstItem() + $key }}</td>
              <td>{{ $berita->judul }}</td>
              <td>{{ $berita->penulis }}</td>
              <td>{{ \Carbon\Carbon::parse($berita->tanggal)->format('d-m-Y') }}</td>
              <td>
                @if($berita->status == 'publish')
                  <span class="badge bg-success">Publish</span>
                @else
                  <span class="badge bg-secondary">Draft</span>
                @endif
              </td>

              {{-- Kolom Gambar --}}
              <td>
                @if($berita->gambar)
                  <img src="{{ asset('storage/foto_berita/'.$berita->gambar) }}?v={{ time() }}" 
                       alt="Gambar" width="80" class="img-thumbnail">
                @else
                  <span class="text-muted">Tidak ada</span>
                @endif
              </td>

              {{-- Kolom Video (TAMBAHAN) --}}
              <td>
    @if($berita->video)
        <video width="120" controls>
            <source src="{{ asset('storage/video_berita/'.$berita->video) }}?v={{ time() }}" type="video/mp4">
            Browser Anda tidak mendukung pemutaran video.
        </video>
    @else
        <span class="text-muted">Tidak ada</span>
    @endif
</td>


              <td>
                <a href="{{ route('beritas.show', $berita->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('beritas.edit', $berita->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('beritas.destroy', $berita->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin ingin menghapus berita ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>

            </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <div class="mt-3">
        {{ $beritas->links() }}
      </div>
    @endif
  </div>
</div>
@endsection
