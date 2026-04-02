@extends('layouts.dashboard')

@section('content')
<div class="card">
  <div class="card-header d-flex justify-content-between align-items-center">
    <h4 class="mb-0">Daftar Jenis Zakat</h4>
    <a href="{{ route('jenis_zakat.create') }}" class="btn btn-primary btn-sm">+ Tambah Jenis</a>
  </div>
  <div class="card-body">

    @if(session('success'))
      <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
      <table class="table table-bordered table-striped">
        <thead>
          <tr>
            <th>No</th>
            <th>Nama Jenis</th>
            <th>Deskripsi</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($jenisZakat as $jenis)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $jenis->jenis_zakat }}</td>
              <td>{{ $jenis->description }}</td>
              <td>
                <a href="{{ route('jenis_zakat.show', $jenis->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('jenis_zakat.edit', $jenis->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('jenis_zakat.destroy', $jenis->id) }}" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin hapus jenis zakat ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="text-center">Belum ada jenis zakat</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="mt-3">
      {{ $jenisZakat->links() }}
    </div>
  </div>
</div>
@endsection
